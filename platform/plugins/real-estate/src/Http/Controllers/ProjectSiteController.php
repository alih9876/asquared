<?php

namespace Botble\RealEstate\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Forms\FormBuilder;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\RealEstate\Forms\ProjectForm;
use Illuminate\Support\Str;
use Botble\RealEstate\Http\Requests\ProjectRequest;
use Botble\RealEstate\Forms\DubaiLocationForm;
use Botble\RealEstate\Http\Requests\DubaiLocationRequest;
use Botble\RealEstate\Forms\ProjectSiteForm;
use Botble\RealEstate\Http\Requests\ProjectSiteRequest;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\Slug\Models\Slug;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\DubaiLocationInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectSiteInterface;
// use Botble\RealEstate\Tables\ProjectTable;
use Botble\RealEstate\Tables\DubaiLocationTable;
use Botble\RealEstate\Tables\ProjectSiteTable;
use Exception;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Illuminate\Http\JsonResponse;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\ProjectSite;
use Illuminate\Support\Facades\Http;
use Botble\RealEstate\Models\Template;
use Illuminate\Http\Request;
use App\Jobs\DeployProjectSite;
use Illuminate\View\View;
use Throwable;

class ProjectSiteController extends BaseController
{
    /**
     * @var ProjectSiteInterface
     */
    protected $projectSiteRepository;

    /**
     * @var FeatureInterface
     */
    protected $featureRepository;

    /**
     * ProjectController constructor.
     * @param ProjectSiteInterface $projectRepository
     * @param FeatureInterface $featureRepository
     */
    public function __construct(ProjectSiteInterface $projectSiteRepository, FeatureInterface $featureRepository)
    {
        $this->projectSiteRepository = $projectSiteRepository;
        $this->featureRepository = $featureRepository;
    }

    /**
     * @param ProjectSiteTable $dataTable
     * @return JsonResponse|View
     * @throws Throwable
     */
    public function index(ProjectSiteTable $dataTable)
    {
        // page_title()->setTitle(trans('plugins/real-estate::project.name'));
        page_title()->setTitle(trans('Micro Sites'));

        return $dataTable->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
       
         page_title()->setTitle(trans('New Project Site'));

        return $formBuilder->create(ProjectSiteForm::class)->renderForm();
    }




    public function generateContent(Request $request)
{
    $request->validate([
        // require at least one of project_id or dubai_location_id
        'project_id' => 'nullable|required_without:dubai_location_id|exists:re_projects,id',
        'dubai_location_id' => 'nullable|required_without:project_id|exists:re_dubai_locations,id',
        'field' => 'required|in:secondary_title,secondary_description,amenities_title,amenities_description,tertiary_title,tertiary_description'
    ]);

    $project = null;
    $dubaiLocation = null;

    // Prefer explicit project_id when provided
    if ($request->filled('project_id')) {
        $project = Project::with(['dubaiLocation', 'investor'])->find($request->input('project_id'));
        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found.'
            ], 404);
        }
    } else {
        // project_id not provided, use dubai_location_id
        $dubaiLocation = DubaiLocations::find($request->input('dubai_location_id'));
        if (!$dubaiLocation) {
            return response()->json([
                'success' => false,
                'message' => 'Dubai location not found.'
            ], 404);
        }

        // Try to find a representative project in that location (if you want a different strategy pick accordingly)
        $project = Project::with(['dubaiLocation', 'investor'])
            ->where('dubai_location_id', $dubaiLocation->id)
            ->latest('id') // pick the most recent project in that location; change if you prefer another selection
            ->first();
        // it's OK if $project is null — we'll still build prompt from the location
    }

    // Build project context (use project info when available, otherwise fall back to location)
    $projectContextParts = [];
    if ($project) {
        if (!empty($project->name)) {
            $projectContextParts[] = "Project name: {$project->name}";
        }
        if (!empty($project->dubaiLocation) && !empty($project->dubaiLocation->community)) {
            $projectContextParts[] = "Location: {$project->dubaiLocation->community}";
        } elseif ($dubaiLocation && !empty($dubaiLocation->community)) {
            $projectContextParts[] = "Location: {$dubaiLocation->community}";
        }
        if (!empty($project->investor) && !empty($project->investor->name)) {
            $projectContextParts[] = "Developer: {$project->investor->name}";
        }
        // add other useful project fields if present (e.g., project type, features...)
    } else {
        // No project found — build context from dubaiLocation only
        if ($dubaiLocation) {
            $projectContextParts[] = "Location: {$dubaiLocation->community}";
            // optionally include any other dubaiLocation fields here, e.g. $dubaiLocation->description
        }
    }

    $projectContext = implode(' | ', array_filter($projectContextParts));

    // Build user prompt
    switch ($request->field) {
        case 'secondary_title':
            $userPrompt = "Based on this real estate project/community, generate a single concise title (one sentence) suitable for a project's/community's secondary header. Keep it under 140 characters. {$projectContext}";
            break;
        case 'secondary_description':
            $userPrompt = "Based on this real estate project/community, generate a detailed 1-2 paragraph description for the project's/community's website. Include key features and benefits that would appeal to buyers/renters. {$projectContext}";
            break;
        case 'amenities_title':
            $userPrompt = "Based on this real estate project/community, generate a single concise amenities title (one sentence) for the amenities section. Keep it under 140 characters. {$projectContext}";
            break;
        case 'amenities_description':
            $userPrompt = "Based on this real estate project/community, generate a 1-2 paragraph amenities description highlighting available amenities and benefits for residents. {$projectContext}";
            break;
        case 'tertiary_title':
            $userPrompt = "Based on this real estate project/community, generate a single concise tertiary title (one sentence) suitable for a secondary heading. Keep it under 140 characters. {$projectContext}";
            break;
        case 'tertiary_description':
            $userPrompt = "Based on this real estate project/community, generate a 1-2 paragraph secondary description for the project's/community's website that includes features and benefits. {$projectContext}";
            break;
        default:
            return response()->json([
                'success' => false,
                'message' => 'Invalid field'
            ], 422);
    }

    // OpenAI key check
    $openaiKey = env('OPENAI_API_KEY');
    if (empty($openaiKey)) {
        return response()->json([
            'success' => false,
            'message' => 'OpenAI API key not configured.'
        ], 500);
    }

    try {
        $payload = [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a creative copywriter who writes short, persuasive, and clear marketing copy for real estate websites.'
                ],
                [
                    'role' => 'user',
                    'content' => $userPrompt
                ]
            ],
            'temperature' => 0.7,
            'top_p' => 0.95,
            'max_tokens' => 256,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $openaiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', $payload);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'OpenAI API request failed',
                'details' => $response->body()
            ], 500);
        }

        $json = $response->json();
        $content = $json['choices'][0]['message']['content'] ?? '';

        // Post-processing
        if (in_array($request->field, ['secondary_title', 'amenities_title', 'tertiary_title'])) {
            $content = trim(preg_replace('/\s+/', ' ', $content)); // single line
            $content = str_replace('"', '', $content); // remove quotes
            if (mb_strlen($content) > 140) {
                $content = mb_substr($content, 0, 137) . '...';
            }
        } else {
            $content = trim($content);
        }

        return response()->json([
            'success' => true,
            'content' => $content,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}




// public function generateContent(Request $request)
// {
//     $request->validate([
//         'project_id' => 'required|exists:re_projects,id',
//         'field' => 'required|in:secondary_title,secondary_description,amenities_title,amenities_description,tertiary_title,tertiary_description'
//     ]);

//     $project = Project::find($request->input('project_id'));

//     // Use your OpenAI key here (set in .env as OPENAI_API_KEY)
//     $openaiKey = env('OPENAI_API_KEY');
//     if (empty($openaiKey)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'OpenAI API key not configured.'
//         ], 500);
//     }

//     // Build user prompt based on requested field
//     $userPrompt = '';
//     $projectContext = "Project name: {$project->name}";
//     // If you have more project fields you can append them for richer prompts:
//     if (!empty($project->dubaiLocation)) {
//         $projectContext .= " | Location: {$project->dubaiLocation->community}";
//     }
//     if (!empty($project->investor)) {
//         $projectContext .= " | Developer: {$project->investor->name}";
//     }
//     // Add any other fields you find useful here, e.g. $project->project_type, $project->features, etc.

//     switch ($request->field) {
//         case 'secondary_title':
//             $userPrompt = "Based on this real estate project, generate a single concise title (one sentence) suitable for a project's secondary header. Keep it under 140 characters. {$projectContext}";
//             break;
//         case 'secondary_description':
//             $userPrompt = "Based on this real estate project, generate a detailed 1-2 paragraph description for the project's website. Include key features and benefits that would appeal to buyers/renters. {$projectContext}";
//             break;
//         case 'amenities_title':
//             $userPrompt = "Based on this real estate project, generate a single concise amenities title (one sentence) for the amenities section. Keep it under 140 characters. {$projectContext}";
//             break;
//         case 'amenities_description':
//             $userPrompt = "Based on this real estate project, generate a 1-2 paragraph amenities description highlighting available amenities and benefits for residents. {$projectContext}";
//             break;
//         case 'tertiary_title':
//             $userPrompt = "Based on this real estate project, generate a single concise tertiary title (one sentence) suitable for a secondary heading. Keep it under 140 characters. {$projectContext}";
//             break;
//         case 'tertiary_description':
//             $userPrompt = "Based on this real estate project, generate a 1-2 paragraph secondary description for the project's website that includes features and benefits. {$projectContext}";
//             break;
//         default:
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Invalid field'
//             ], 422);
//     }

//     try {
//         // Map Gemini generation settings -> ChatGPT params
//         $payload = [
//             'model' => 'gpt-3.5-turbo',
//             'messages' => [
//                 [
//                     'role' => 'system',
//                     'content' => 'You are a creative copywriter who writes short, persuasive, and clear marketing copy for real estate websites.'
//                 ],
//                 [
//                     'role' => 'user',
//                     'content' => $userPrompt
//                 ]
//             ],
//             'temperature' => 0.7,
//             'top_p' => 0.95,
//             'max_tokens' => 256,
//         ];

//         $response = Http::withHeaders([
//             'Authorization' => 'Bearer ' . $openaiKey,
//             'Content-Type' => 'application/json',
//         ])->post('https://api.openai.com/v1/chat/completions', $payload);

//         dd($response->json());
//         if ($response->failed()) {
//             // Provide the remote response body as message for easier debugging
//             $body = $response->body();
//             return response()->json([
//                 'success' => false,
//                 'message' => 'OpenAI API request failed',
//                 'details' => $body
//             ], 500);
//         }

//         $json = $response->json();
//         $content = $json['choices'][0]['message']['content'] ?? '';

//         // Post-processing: clean up titles (single line, remove extra quotes), keep descriptions intact
//         if (in_array($request->field, ['secondary_title', 'amenities_title', 'tertiary_title'])) {
//             $content = trim(preg_replace('/\s+/', ' ', $content)); // single line
//             $content = str_replace('"', '', $content); // remove quotes
//             // enforce 140 char limit if present (optional)
//             if (mb_strlen($content) > 140) {
//                 // try to trim gracefully
//                 $content = mb_substr($content, 0, 137) . '...';
//             }
//         } else {
//             // descriptions: trim but preserve paragraphs
//             $content = trim($content);
//         }

//         return response()->json([
//             'success' => true,
//             'content' => $content,
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }




//     public function generateContent(Request $request)
// {
//     $request->validate([
//         'project_id' => 'required|exists:re_projects,id',
//         'field' => 'required|in:secondary_title,secondary_description,amenities_title,amenities_description,tertiary_title,tertiary_description'
//     ]);

//     $project = Project::find($request->input('project_id'));
//       $aiEndpoint= 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';
//         $aiApiKey = env('GEMINI_API_KEY');
    
//     try {
//         $prompt = '';
//         if ($request->field === 'secondary_title') {
//             $prompt = "Generate a single title in one sentence for a real estate project website based on this project: {$project->name}. Keep it concise under 140 characters.";
//         } else if($request->field === 'secondary_description') {
//             $prompt = "Generate a detailed 1-2 paragraph description for a real estate project website based on this project: {$project->name}. Include key features and benefits.";
//         }
//         else if ($request->field === 'amenities_title') {
//             $prompt = "Generate a single amenities title in one sentence for a real estate project website based on this project: {$project->name}. Keep it concise under 140 characters.";
//         }
//         else if($request->field === 'amenities_description') {
//             $prompt = "Generate a detailed 1-2 amenities related paragraph description for a real estate project website based on this project: {$project->name}. Include key features and benefits.";
//         }
//         else if ($request->field === 'tertiary_title') {
//             $prompt = "Generate a single secondary title in one sentence for a real estate project website based on this project: {$project->name}. Keep it concise under 140 characters.";
//         }
//         else if($request->field === 'tertiary_description') {
//             $prompt = "Generate a detailed 1-2 paragraph secondary description for a real estate project website based on this project: {$project->name}. Include key features and benefits.";
//         }

//         $response = Http::withHeaders([
//             'Content-Type' => 'application/json',
//         ])->post("{$aiEndpoint}?key={$aiApiKey}", [
//             "contents" => [
//                 "parts" => [
//                      ['text' => $prompt]
//                 ]
//             ],
//             "generationConfig" => [
//                 "temperature" => 0.7,
//                 "topK" => 1,
//                 "topP" => 0.95,
//                 "maxOutputTokens" => 256,
//             ]
//         ]);

//         $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
//         // For title - clean up single line
//         if ($request->field === 'secondary_title') {
//             $content = trim(preg_replace('/\s+/', ' ', $content));
//             $content = str_replace('"', '', $content);
//         }
//         // For description - keep formatting
//         else if($request->field === 'secondary_description') {
//             $content = trim($content);
//         }
//         else if ($request->field === 'amenities_title') {
//             $content = trim(preg_replace('/\s+/', ' ', $content));
//             $content = str_replace('"', '', $content);
//         }
//         else if($request->field === 'amenities_description') {
//             $content = trim($content);
//         }
//         else if ($request->field === 'tertiary_title') {
//             $content = trim(preg_replace('/\s+/', ' ', $content));
//             $content = str_replace('"', '', $content);
//         }
//         else if($request->field === 'tertiary_description') {
//             $content = trim($content);
//         }

    
//         return response()->json([
//             'success' => true,
//             'content' => $content,
//         ]);
//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }





    //  public function generateContent(Request $request)
    // {
    //     $request->validate([
    //         'project_id' => 'required|exists:re_projects,id',
    //         'field' => 'required|in:secondary_title'
    //     ]);
     
    //     $project = Project::find($request->input('project_id'));
         
    //     $aiEndpoint= 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
    //     $aiApiKey = env('GEMINI_API_KEY');
      
    //     try {
    //         // $response = Http::withHeaders([
    //         //     'Content-Type' => 'application/json',
    //         // ])->post('https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent?key=YOUR_API_KEY', [
    //         //     'contents' => [
    //         //         'parts' => [
    //         //             ['text' => "Generate a compelling secondary title for a real estate project website based on this project description: {$project->name}. {$project->content}"]
    //         //         ]
    //         //     ]
    //         // ]);

    //         $response = Http::withHeaders([
    //         'Content-Type' => 'application/json',
    //         ])->post("{$aiEndpoint}?key={$aiApiKey}", [
    //             "contents" => [
    //                 "parts" => [
    //                      ['text' => "Generate a single title in one sentence for a real estate project website based on this project: {$project->name}. Keep it concise under 140 characters."]
    //                 ]
    //             ],
    //             "generationConfig" => [
    //                 "temperature" => 0.7,
    //                 "topK" => 1,
    //                 "topP" => 0.95,
    //                 "maxOutputTokens" => 256,
    //             ]
    //         ]);

    //          $content = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? '';
    //          $singleLineContent = trim(preg_replace('/\s+/', ' ', $content)); // Remove line breaks
    //         $singleLineContent = str_replace('"', '', $singleLineContent); // Remove quotes

    //         return response()->json([
    //             'success' => true,
    //             'content' => $singleLineContent,
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }


    /**   
     * @param DubaiLocationRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    // public function store(ProjectSiteRequest $request, BaseHttpResponse $response)
    // {
      
    //     $checkCase = ProjectSite::where('project_id',$request->input('project_id'))->where('template_id',$request->input('template_id'))->first();
    
      
    //     if($checkCase){
    //         return $response
    //          ->setError()
    //         ->setPreviousUrl(route('project_site.create'))
    //         ->setNextUrl(route('project_site.create'))
    //         ->setMessage(trans('Given Project Already Added For Current Template'));
    //     }
      
    //     //  1) Persist the DB record first so we have an ID
    //     if($request->input('logo_type') == 1){
    //         $logoText = $request->input('logo_text');
    //         $logoImage = null;
    //     }
    //     else{
    //         $logoText = null;
    //         $logoImage = $request->input('logo_image');
    //     }
      
        


     



    //     $amenities  = $request->input('amenities');
    //     // Retrieve uploaded files
    //     $uploadedAmenitiesFiles = $request->file('amenities.icon') ?: [];
      
    //     // Prepare arrays to match target format
    //     $finalAmenities = [
    //         'icon'       => [],
    //         'amenity_id' => [],
    //         'subtitle'   => [],
          
    //     ];

    //     foreach ($amenities['amenity_id'] as $index => $amenityId) {
    //         $iconPath = null;
          
    //         if (isset($uploadedAmenitiesFiles[$index]) && $uploadedAmenitiesFiles[$index]->isValid()) {
    //             $file = $uploadedAmenitiesFiles[$index];
    //             if ($file->isValid()) {
    //                 $iconPath = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
    //                 $file->move(public_path('amenities_icons'), $iconPath);
    //             }
    //         }
    //         // Use existing icon if no new upload
    //         elseif (!empty($amenities['existing_icon'][$index])) {
    //             $iconPath = $amenities['existing_icon'][$index];
    //         }
          
    //         $finalAmenities['icon'][]       = $iconPath;
    //         $finalAmenities['amenity_id'][] = $amenityId;
    //         $finalAmenities['subtitle'][]   = $amenities['subtitle'][$index] ?? null;
    //     }
    //      $finalAmenitiesJSON=json_encode($finalAmenities);

     





    //     $communityFeatures  = $request->input('community_features');
    //     // Retrieve uploaded files
    //     $uploadedCommunityFeatureFiles = $request->file('community_features.icon') ?: [];
        
    //     // Prepare arrays to match target format
    //     $finalCommunityFeatures = [
    //         'icon'       => [],
    //         'feature_id' => [],
    //         'subtitle'   => [],
          
    //     ];
    //     foreach ($communityFeatures['feature_id'] as $index => $featureId) {
    //         $iconPath2 = null;

    //         if (isset($uploadedCommunityFeatureFiles[$index]) && $uploadedCommunityFeatureFiles[$index]->isValid()) {
    //             $file2 = $uploadedCommunityFeatureFiles[$index];
    //             if ($file2->isValid()) {
    //                 $iconPath2 = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file2->getClientOriginalExtension();
    //                 $file2->move(public_path('community_feature_icons'), $iconPath2);
    //             }
    //         }
    //         // Use existing icon if no new upload
    //         elseif (!empty($communityFeatures['existing_icon'][$index])) {
    //             $iconPath2 = $communityFeatures['existing_icon'][$index];
    //         }


    //         $finalCommunityFeatures['icon'][]       = $iconPath;
    //         $finalCommunityFeatures['feature_id'][] = $featureId;
    //         $finalCommunityFeatures['subtitle'][]   = $communityFeatures['subtitle'][$index] ?? null;
         
    //     }
    //     $finalCommunityFeaturesJSON=json_encode($finalCommunityFeatures);


   
  
    //     $secondary_bullet_points  = $request->input('secondary_bullet_points');
    //     // Retrieve uploaded files
    //     $uploadedSecondaryBulletFiles = $request->file('secondary_bullet_points.icon') ?: [];
      
    //     // Prepare arrays to match target format
    //     $finalSecBullets = [
    //         'icon'       => [],
    //         'title' => [],
    //         'subtitle'   => [],
          
    //     ];
    //     foreach ($secondary_bullet_points['title'] as $index => $title) {
    //         $subtitleSecBullets = $secondary_bullet_points['subtitle'][$index] ?? null;
    //         $existingFileSecBullets = $secondary_bullet_points['icon'][$index] ?? null;
    //         $fileNameSecBullets = $existingFileSecBullets;

    //          // Handle new upload if provided
    //         if (isset($uploadedSecondaryBulletFiles[$index]) && $uploadedSecondaryBulletFiles[$index]->isValid()) {
    //             $file = $uploadedSecondaryBulletFiles[$index];
    //             $fileNameSecBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
    //             $file->move(public_path('secondary_bullet_points_icons'), $fileNameSecBullets);
    //         }
        
    //         $finalSecBullets['icon'][]       = $fileNameSecBullets;
    //         $finalSecBullets['title'][] = $title;
    //         $finalSecBullets['subtitle'][]   = $subtitleSecBullets;
         
    //     }
    //     $finalSecBulletsJSON=json_encode($finalSecBullets);













    //     $tertiary_bullet_points  = $request->input('tertiary_bullet_points');
    //     // Retrieve uploaded files
    //     $uploadedTertiaryBulletFiles = $request->file('tertiary_bullet_points.icon') ?: [];
      
    //     // Prepare arrays to match target format
    //     $finalTerBullets = [
    //         'icon'       => [],
    //         'title' => [],
    //         'subtitle'   => [],
          
    //     ];
    //     foreach ($tertiary_bullet_points['title'] as $index => $title) {
    //         $subtitleTerBullets = $tertiary_bullet_points['subtitle'][$index] ?? null;
    //         $existingFileTerBullets = $tertiary_bullet_points['icon'][$index] ?? null;
    //         $fileNameTerBullets = $existingFileTerBullets;

    //          // Handle new upload if provided
    //         if (isset($uploadedTertiaryBulletFiles[$index]) && $uploadedTertiaryBulletFiles[$index]->isValid()) {
    //             $file = $uploadedTertiaryBulletFiles[$index];
    //             $fileNameTerBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
    //             $file->move(public_path('tertiary_bullets_icons'), $fileNameTerBullets);
    //         }
        
    //         $finalTerBullets['icon'][]       = $fileNameTerBullets;
    //         $finalTerBullets['title'][] = $title;
    //         $finalTerBullets['subtitle'][]   = $subtitleTerBullets;
         
    //     }
    //     $finalTerBulletsJSON=json_encode($finalTerBullets);





















    //     $quarternary_bullet_points  = $request->input('quarternary_bullet_points');
    //     // Retrieve uploaded files
    //     $uploadedQuarternaryBulletFiles = $request->file('quarternary_bullet_points.icon') ?: [];
      
    //     // Prepare arrays to match target format
    //     $finalQuarBullets = [
    //         'icon'       => [],
    //         'title' => [],
    //         'subtitle'   => [],
          
    //     ];
    //     foreach ($quarternary_bullet_points['title'] as $index => $title) {
    //         $subtitleQuarBullets = $quarternary_bullet_points['subtitle'][$index] ?? null;
    //         $existingFileQuarBullets = $quarternary_bullet_points['icon'][$index] ?? null;
    //         $fileNameQuarBullets = $existingFileQuarBullets;

    //          // Handle new upload if provided
    //         if (isset($uploadedQuarternaryBulletFiles[$index]) && $uploadedQuarternaryBulletFiles[$index]->isValid()) {
    //             $file = $uploadedQuarternaryBulletFiles[$index];
    //             $fileNameQuarBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
    //             $file->move(public_path('quarternary_bullets_icons'), $fileNameQuarBullets);
    //         }
        
    //         $finalQuarBullets['icon'][]       = $fileNameQuarBullets;
    //         $finalQuarBullets['title'][] = $title;
    //         $finalQuarBullets['subtitle'][]   = $subtitleQuarBullets;
         
    //     }
    //     $finalQuarBulletsJSON=json_encode($finalQuarBullets);










    //     $location_section_bullets  = $request->input('location_section_bullets');
    
    //     // Prepare arrays to match target format
    //     $finalLocationBullets = [
    //         'title' => [],
    //         'subtitle'   => [],
          
    //     ];
    //     foreach ($location_section_bullets['title'] as $index => $title) {
    //         $subtitleLocationBullets = $location_section_bullets['subtitle'][$index] ?? null;
          
        

    //         $finalLocationBullets['title'][] = $title;
    //         $finalLocationBullets['subtitle'][]   = $subtitleLocationBullets;
         
    //     }
    //     $finalLocationBulletsJSON=json_encode($finalLocationBullets);













    
   
 
    //     $site = ProjectSite::create([
    //         'project_id'  => $request->input('project_id'),
    //         'template_id' => $request->input('template_id'),
    //         'site_url'    => $request->input('site_url'),      // e.g. "codirotech.com"
    //         'launch_date' => $request->input('launch_date'),
    //         'heading' => $request->input('heading'),
    //         'sub_title' => $request->input('sub_title'),
    //         'end_date'    => $request->input('end_date'),
    //         'whatsapp_number'    => $request->input('whatsapp_number'),
    //          'email'    => $request->input('email'),
    //         'phone_number'    => $request->input('phone_number'),
    //          'logo_type'    => $request->input('logo_type'),
    //          'logo_text'    => $logoText,
    //          'logo_image'    => $logoImage,
    //         'secondary_title'    => $request->input('secondary_title'),
    //         'secondary_description'    => $request->input('secondary_description'),
    //         'amenities_title'    => $request->input('amenities_title'),
    //         'amenities_description'    => $request->input('amenities_description'),
    //         'community_features_title'    => $request->input('community_features_title'),
    //         'community_features_description'    => $request->input('community_features_description'),
    //         'tertiary_title'    => $request->input('tertiary_title'),
    //         'tertiary_description'    => $request->input('tertiary_description'),
    //         'quarternary_title'    => $request->input('quarternary_title'),
    //         'quarternary_description'    => $request->input('quarternary_description'),
    //         'footer_description'    => $request->input('footer_description'),
    //         'footer_line'    => $request->input('footer_line'),
    //         'facebook'    => $request->input('facebook'),
    //         'twitter'    => $request->input('twitter'),
    //         'instagram'    => $request->input('instagram'),
    //         'linkedin'    => $request->input('linkedin'),
    //         'address'    => $request->input('address'),
    //         'video'    => $request->input('video'),
    //         'secondary_image_one'    => $request->input('secondary_image_one'),
    //         'secondary_image_two'    => $request->input('secondary_image_two'),
    //         'secondary_image_three'    => $request->input('secondary_image_three'),
    //         'secondary_image_four'    => $request->input('secondary_image_four'),
    //         'tertiary_banner_image'    => $request->input('tertiary_banner_image'),
    //         'quarternary_banner_image'    => $request->input('quarternary_banner_image'),
    //         'header_banner_image'    => $request->input('header_banner_image'),
    //         'community_feature_banner_image'    => $request->input('community_feature_banner_image'),
    //         'properties_section_title'    => $request->input('properties_section_title'),
    //         'properties_section_description'    => $request->input('properties_section_description'),
    //          'location_section_title'    => $request->input('location_section_title'),
    //         'location_section_description'    => $request->input('location_section_description'),
    //         'amenities'              =>$finalAmenitiesJSON,
    //         'secondary_bullet_points'              =>$finalSecBulletsJSON,
    //          'community_features'              =>$finalCommunityFeaturesJSON,
    //           'tertiary_bullet_points'              =>$finalTerBulletsJSON,
    //            'quarternary_bullet_points'              =>$finalQuarBulletsJSON,
    //               'location_section_bullets'              =>$finalLocationBulletsJSON,
    //             'images'              =>json_encode($request->input('images', [])),
    //              'faqs'              =>json_encode($request->input('faqs', [])),
    //     ]);
    //     // $site = ProjectSite::where('id',1)->first();
    
    //     $template = Template::findOrFail($site->template_id);

    //     // Compute the full path to the template’s root
    //     $templateRoot = base_path("public/{$template->directory}");
    //     $envFile = $templateRoot . '/.env';

    //     // Get project
    //     $project = Project::findOrFail($site->project_id);

    //     // Get the project slug
    //     $slug = Slug::where('reference_id',$project->id)->where('reference_type', 'Botble\RealEstate\Models\Project')->where('prefix','projects')->value('key');
            
    //     // Fallback to project ID if no slug found (optional)
    //     $slug = $slug ?? $project->id;

    //     $baseUrl = config('app.url') . '/api/project_site/'.$site->template_id.'/'. $slug;
    //     $line    = "BASE_URL={$baseUrl}";

    //     if (!File::exists($envFile)) {
    //         File::put($envFile, $line . PHP_EOL);
    //     } else {
    //         $contents = File::get($envFile);
    //         if (Str::contains($contents, 'BASE_URL=')) {
    //             // replace existing
    //             $contents = preg_replace(
    //                 '/^BASE_URL=.*$/m',
    //                 $line,
    //                 $contents
    //             );
    //         } else {
    //              $contents .= PHP_EOL . $line . PHP_EOL;
    //         }
    //         File::put($envFile, $contents);
    //     }

    //     // 3) Run `npm run build` inside that folder
         
       
    //         try {
    //         $process = Process::fromShellCommandline('npm run build', $templateRoot);
    //         $process->setTimeout(300);
    //         $process->run();

    //         if (! $process->isSuccessful()) {
    //             throw new ProcessFailedException($process);
    //         }
    //     } catch (\Throwable $e) {
    //         Log::error("Template build failed: " . $e->getMessage());
    //         return back()->withErrors([
    //             'build' => 'Could not build template assets from npm run build command. Check logs.'
    //         ]);
    //     }

        

    //     // 4) Copy the newly-built folder to the domain’s public_html
    //     $buildDirName = $template->build_directory; // e.g. ".next" or "build" or "dist"
    //     $source        = "{$templateRoot}/{$buildDirName}";
    //     $destination   = public_path("domains/{$site->site_url}/public_html");


    //     // ensure target exists (or clean old)
    //     if (File::exists($destination)) {
    //         File::deleteDirectory($destination);
    //     }
    //     // copy everything from source → destination
    //     File::copyDirectory($source, $destination);


     
   
    //     return $response
    //         ->setPreviousUrl(route('project_site.index'))
    //         ->setNextUrl(route('project_site.edit', $site->id))
    //         ->setMessage(trans('core/base::notices.create_success_message'));
    // }



//     public function store(ProjectSiteRequest $request, BaseHttpResponse $response)
// {
//     return DB::transaction(function () use ($request, $response) {
//         try {
//             $siteType = $request->input('site_type'); // 0 = Project, 1 = Community
//             $projectId = $siteType == 0 ? $request->input('project_id') : null;
//             $dubaiLocationId = $siteType == 1 ? $request->input('dubai_location_id') : null;

//              // Validate unique combination depending on type
//             $checkCaseQuery = ProjectSite::where('template_id', $request->input('template_id'));

//             if ($siteType == 0 && $projectId) {
//                 $checkCaseQuery->where('project_id', $projectId);
//             } elseif ($siteType == 1 && $dubaiLocationId) {
//                 $checkCaseQuery->where('dubai_location_id', $dubaiLocationId);
//             }

//             $checkCase = $checkCaseQuery->first();
//             // $checkCase = ProjectSite::where('project_id', $request->input('project_id'))
//             //     ->where('template_id', $request->input('template_id'))
//             //     ->first();


//             if ($checkCase) {
//                 $duplicateName = $siteType == 0 ? 'Project' : 'Community';
//                 return $response
//                     ->setError()
//                     ->withInput()
//                     ->setPreviousUrl(route('project_site.create'))
//                     ->setNextUrl(route('project_site.create'))
//                     ->setMessage(trans("Given {$duplicateName} Already Added For Current Template"));
//             }
//             // if ($checkCase) {
//             //     return $response
//             //         ->setError()
//             //          ->withInput() // Add this line to flash input data
//             //         ->setPreviousUrl(route('project_site.create'))
//             //         ->setNextUrl(route('project_site.create'))
//             //         ->setMessage(trans('Given Project Already Added For Current Template'));
//             // }

//             // Handle logo type
//             if ($request->input('logo_type') == 1) {
//                 $logoText = $request->input('logo_text');
//                 $logoImage = null;
//             } else {
//                 $logoText = null;
//                 $logoImage = $request->input('logo_image');
//             }

//             // Process amenities
//             $amenities = $request->input('amenities');
//             $uploadedAmenitiesFiles = $request->file('amenities.icon') ?: [];
//             $finalAmenities = [
//                 'icon' => [],
//                 'amenity_id' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($amenities['amenity_id'] as $index => $amenityId) {
//                 $iconPath = null;
//                 if (isset($uploadedAmenitiesFiles[$index]) && $uploadedAmenitiesFiles[$index]->isValid()) {
//                     $file = $uploadedAmenitiesFiles[$index];
//                     if ($file->isValid()) {
//                         $iconPath = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
//                         $file->move(public_path('amenities_icons'), $iconPath);
//                     }
//                 } elseif (!empty($amenities['existing_icon'][$index])) {
//                     $iconPath = $amenities['existing_icon'][$index];
//                 }

//                 $finalAmenities['icon'][] = $iconPath;
//                 $finalAmenities['amenity_id'][] = $amenityId;
//                 $finalAmenities['subtitle'][] = $amenities['subtitle'][$index] ?? null;
//             }
//             $finalAmenitiesJSON = json_encode($finalAmenities);

//             // Process community features
//             $communityFeatures = $request->input('community_features');
//             $uploadedCommunityFeatureFiles = $request->file('community_features.icon') ?: [];
//             $finalCommunityFeatures = [
//                 'icon' => [],
//                 'feature_id' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($communityFeatures['feature_id'] as $index => $featureId) {
//                 $iconPath2 = null;
//                 if (isset($uploadedCommunityFeatureFiles[$index]) && $uploadedCommunityFeatureFiles[$index]->isValid()) {
//                     $file2 = $uploadedCommunityFeatureFiles[$index];
//                     if ($file2->isValid()) {
//                         $iconPath2 = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file2->getClientOriginalExtension();
//                         $file2->move(public_path('community_feature_icons'), $iconPath2);
//                     }
//                 } elseif (!empty($communityFeatures['existing_icon'][$index])) {
//                     $iconPath2 = $communityFeatures['existing_icon'][$index];
//                 }

//                 $finalCommunityFeatures['icon'][] = $iconPath2;
//                 $finalCommunityFeatures['feature_id'][] = $featureId;
//                 $finalCommunityFeatures['subtitle'][] = $communityFeatures['subtitle'][$index] ?? null;
//             }
//             $finalCommunityFeaturesJSON = json_encode($finalCommunityFeatures);

//             // Process secondary bullet points
//             $secondary_bullet_points = $request->input('secondary_bullet_points');
//             $uploadedSecondaryBulletFiles = $request->file('secondary_bullet_points.icon') ?: [];
//             $finalSecBullets = [
//                 'icon' => [],
//                 'title' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($secondary_bullet_points['title'] as $index => $title) {
//                 $subtitleSecBullets = $secondary_bullet_points['subtitle'][$index] ?? null;
//                 $existingFileSecBullets = $secondary_bullet_points['icon'][$index] ?? null;
//                 $fileNameSecBullets = $existingFileSecBullets;

//                 if (isset($uploadedSecondaryBulletFiles[$index]) && $uploadedSecondaryBulletFiles[$index]->isValid()) {
//                     $file = $uploadedSecondaryBulletFiles[$index];
//                     $fileNameSecBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
//                     $file->move(public_path('secondary_bullet_points_icons'), $fileNameSecBullets);
//                 }

//                 $finalSecBullets['icon'][] = $fileNameSecBullets;
//                 $finalSecBullets['title'][] = $title;
//                 $finalSecBullets['subtitle'][] = $subtitleSecBullets;
//             }
//             $finalSecBulletsJSON = json_encode($finalSecBullets);

//             // Process tertiary bullet points
//             $tertiary_bullet_points = $request->input('tertiary_bullet_points');
//             $uploadedTertiaryBulletFiles = $request->file('tertiary_bullet_points.icon') ?: [];
//             $finalTerBullets = [
//                 'icon' => [],
//                 'title' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($tertiary_bullet_points['title'] as $index => $title) {
//                 $subtitleTerBullets = $tertiary_bullet_points['subtitle'][$index] ?? null;
//                 $existingFileTerBullets = $tertiary_bullet_points['icon'][$index] ?? null;
//                 $fileNameTerBullets = $existingFileTerBullets;

//                 if (isset($uploadedTertiaryBulletFiles[$index]) && $uploadedTertiaryBulletFiles[$index]->isValid()) {
//                     $file = $uploadedTertiaryBulletFiles[$index];
//                     $fileNameTerBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
//                     $file->move(public_path('tertiary_bullets_icons'), $fileNameTerBullets);
//                 }

//                 $finalTerBullets['icon'][] = $fileNameTerBullets;
//                 $finalTerBullets['title'][] = $title;
//                 $finalTerBullets['subtitle'][] = $subtitleTerBullets;
//             }
//             $finalTerBulletsJSON = json_encode($finalTerBullets);

//             // Process quarternary bullet points
//             $quarternary_bullet_points = $request->input('quarternary_bullet_points');
//             $uploadedQuarternaryBulletFiles = $request->file('quarternary_bullet_points.icon') ?: [];
//             $finalQuarBullets = [
//                 'icon' => [],
//                 'title' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($quarternary_bullet_points['title'] as $index => $title) {
//                 $subtitleQuarBullets = $quarternary_bullet_points['subtitle'][$index] ?? null;
//                 $existingFileQuarBullets = $quarternary_bullet_points['icon'][$index] ?? null;
//                 $fileNameQuarBullets = $existingFileQuarBullets;

//                 if (isset($uploadedQuarternaryBulletFiles[$index]) && $uploadedQuarternaryBulletFiles[$index]->isValid()) {
//                     $file = $uploadedQuarternaryBulletFiles[$index];
//                     $fileNameQuarBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
//                     $file->move(public_path('quarternary_bullets_icons'), $fileNameQuarBullets);
//                 }

//                 $finalQuarBullets['icon'][] = $fileNameQuarBullets;
//                 $finalQuarBullets['title'][] = $title;
//                 $finalQuarBullets['subtitle'][] = $subtitleQuarBullets;
//             }
//             $finalQuarBulletsJSON = json_encode($finalQuarBullets);

//             // Process location section bullets
//             $location_section_bullets = $request->input('location_section_bullets');
//             $finalLocationBullets = [
//                 'title' => [],
//                 'subtitle' => [],
//             ];

//             foreach ($location_section_bullets['title'] as $index => $title) {
//                 $subtitleLocationBullets = $location_section_bullets['subtitle'][$index] ?? null;
//                 $finalLocationBullets['title'][] = $title;
//                 $finalLocationBullets['subtitle'][] = $subtitleLocationBullets;
//             }
//             $finalLocationBulletsJSON = json_encode($finalLocationBullets);

//             // Create the project site record
//             $site = ProjectSite::create([
//                 'site_type' => $siteType, // <-- add this line
//                 'project_id' => $projectId,
//                 'dubai_location_id' => $dubaiLocationId,
//                 'template_id' => $request->input('template_id'),
//                 'site_url' => $request->input('site_url'),
//                 // 'site_url' => 'https://mail.hostinger.com/',
//                 'launch_date' => $request->input('launch_date'),
//                 'heading' => $request->input('heading'),
//                 'sub_title' => $request->input('sub_title'),
//                 'end_date' => $request->input('end_date'),
//                 'whatsapp_number' => $request->input('whatsapp_number'),
//                 'email' => $request->input('email'),
//                 'phone_number' => $request->input('phone_number'),
//                 'logo_type' => $request->input('logo_type'),
//                 'logo_text' => $logoText,
//                 'logo_image' => $logoImage,
//                 'secondary_title' => $request->input('secondary_title'),
//                 'secondary_description' => $request->input('secondary_description'),
//                 'amenities_title' => $request->input('amenities_title'),
//                 'amenities_description' => $request->input('amenities_description'),
//                 'community_features_title' => $request->input('community_features_title'),
//                 'community_features_description' => $request->input('community_features_description'),
//                 'tertiary_title' => $request->input('tertiary_title'),
//                 'tertiary_description' => $request->input('tertiary_description'),
//                 'quarternary_title' => $request->input('quarternary_title'),
//                 'quarternary_description' => $request->input('quarternary_description'),
//                 'footer_description' => $request->input('footer_description'),
//                 'footer_line' => $request->input('footer_line'),
//                 'facebook' => $request->input('facebook'),
//                 'twitter' => $request->input('twitter'),
//                 'instagram' => $request->input('instagram'),
//                 'linkedin' => $request->input('linkedin'),
//                 'address' => $request->input('address'),
//                 'video' => $request->input('video'),
//                 'secondary_image_one' => $request->input('secondary_image_one'),
//                 'secondary_image_two' => $request->input('secondary_image_two'),
//                 'secondary_image_three' => $request->input('secondary_image_three'),
//                 'secondary_image_four' => $request->input('secondary_image_four'),
//                 'tertiary_banner_image' => $request->input('tertiary_banner_image'),
//                 'quarternary_banner_image' => $request->input('quarternary_banner_image'),
//                 'header_banner_image' => $request->input('header_banner_image'),
//                 'community_feature_banner_image' => $request->input('community_feature_banner_image'),
//                 'properties_section_title' => $request->input('properties_section_title'),
//                 'properties_section_description' => $request->input('properties_section_description'),
//                 'location_section_title' => $request->input('location_section_title'),
//                 'location_section_description' => $request->input('location_section_description'),
//                 'amenities' => $finalAmenitiesJSON,
//                 'secondary_bullet_points' => $finalSecBulletsJSON,
//                 'community_features' => $finalCommunityFeaturesJSON,
//                 'tertiary_bullet_points' => $finalTerBulletsJSON,
//                 'quarternary_bullet_points' => $finalQuarBulletsJSON,
//                 'location_section_bullets' => $finalLocationBulletsJSON,
//                 'images' => json_encode($request->input('images', [])),
//                 'faqs' => json_encode($request->input('faqs', [])),
//             ]);

//             // DB::commit();

//             $template = Template::findOrFail($site->template_id);
//             $templateRoot = base_path("public/{$template->directory}");
//             $envFile = $templateRoot . '/.env';

//               // For BASE_URL, pick slug depending on site type
//             if ($siteType == 0) {
//                 $project = Project::findOrFail($site->project_id);
//                 $slug = Slug::where('reference_id', $project->id)
//                     ->where('reference_type', 'Botble\RealEstate\Models\Project')
//                     ->where('prefix', 'projects')
//                     ->value('key');
//             } 
//             else {
//                 $community = DubaiLocations::findOrFail($site->dubai_location_id);
//                 $slug = Slug::where('reference_id', $community->id)
//                     ->where('reference_type', 'Botble\RealEstate\Models\DubaiLocations')
//                     ->where('prefix', 'communities')
//                     ->value('key');
//             }
//             $slug = $slug ?? ($siteType == 0 ? $project->id : $community->id);
//             $baseUrl = config('app.url') . '/api/project_site/' . $site->template_id . '/' . $slug;
//             $line = "BASE_URL={$baseUrl}";

//             // $project = Project::findOrFail($site->project_id);
//             // $slug = Slug::where('reference_id', $project->id)
//             //     ->where('reference_type', 'Botble\RealEstate\Models\Project')
//             //     ->where('prefix', 'projects')
//             //     ->value('key');

//             // $slug = $slug ?? $project->id;
//             // $baseUrl = config('app.url') . '/api/project_site/' . $site->template_id . '/' . $slug;
//             // $line = "BASE_URL={$baseUrl}";

//             try {
//                 if (!File::exists($envFile)) {
//                      // Create new .env file with both VITE_API_* variables and BASE_URL
//                             $content = <<<ENV
//                     # For Templates
//                     VITE_API_BASE_URL=https://acrm.asquared.ae/api/project_site/
                                    
//                     # For Live APIs
//                     VITE_API_LIVE=https://acrm.asquared.ae/api/
                                    
//                     BASE_URL={$baseUrl}
//                     ENV;

                 
//                     // $bytesWritten = File::put($envFile, $line . PHP_EOL);
//                     $bytesWritten = File::put($envFile, $content);
//                     if ($bytesWritten === false) {
//                         DB::rollBack(); // Manually roll back on error
//                         Log::error("Failed to create .env file at: {$envFile}");
//                          return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage(trans("Failed to create .env file at: {$envFile}"));

//                         // throw new \Exception("Failed to create .env file.");
//                     }
                     
//                     Log::info("Created new .env file with BASE_URL: {$line}");
//                 } else {
//                     $contents = File::get($envFile);
                
//                     // Remove existing BASE_URL if present
//                     $contents = preg_replace('/^BASE_URL=.*$/m', '', $contents);

                  
//                     // Ensure we have exactly two newlines before adding BASE_URL
//                     $contents = trim($contents) . PHP_EOL . PHP_EOL . "BASE_URL={$baseUrl}" . PHP_EOL;

//                      // Ensure VITE_API_* variables are present
//                     if (!Str::contains($contents, 'VITE_API_BASE_URL=')) {
//                         $contents = "# For Templates\nVITE_API_BASE_URL=https://acrm.asquared.ae/api/project_site/\n\n" . $contents;
//                     }
                    
//                     if (!Str::contains($contents, 'VITE_API_LIVE=')) {
//                         $contents = "# For Live APIs\nVITE_API_LIVE=https://acrm.asquared.ae/api/\n\n" . $contents;
//                     }
    
//                     // Write the updated contents back
//                     $bytesWritten = File::put($envFile, $contents);
//                     if ($bytesWritten === false) {
//                          return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage(trans("Failed to update .env file."));
//                         // throw new \Exception("Failed to update .env file.");
//                     }
//                     Log::info("Updated .env file with: {$line}");

               
//                 }

//                 // Verify the update by reading back
//                 $updatedContents = File::get($envFile);
          
//                 if (!Str::contains($updatedContents, $line)) {
//                       DB::rollBack(); // Manually roll back on error
//                     Log::error("Verification failed: BASE_URL not found in .env after update.");
//                      return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage(trans("Verification failed: BASE_URL not found in .env after update."));

//                     // throw new \Exception(".env file update verification failed.");
//                 }

//             } catch (\Exception $e) {
//                 DB::rollBack();
//                 Log::error("Env file operation failed: " . $e->getMessage());
//                  return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage(trans("Env file operation failed: " . $e->getMessage()));
//                 // throw new \Exception("Env file processing failed: " . $e->getMessage());
//             }
          
        
      
//             // Run npm build
//             try {
//                 $process = Process::fromShellCommandline('npm run build', $templateRoot);
//                 $process->setTimeout(3000);
//                 $process->run();

              
//                 if (!$process->isSuccessful()) {
//                       DB::rollBack(); // Manually roll back on error
//                       $exception = new ProcessFailedException($process);
//                         // Get the raw error output
                    
//                     $errorOutput = trim($process->getErrorOutput());
//                       // Convert to single line and remove extra spaces
//                     $cleanError = preg_replace('/\s+/', ' ', trim($errorOutput));
//                     $userMessage = "Template Build failed: " . $cleanError;
                  
                    
//                       return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage($userMessage);

                     
//                     // throw new ProcessFailedException($process);
//                 }
//             } catch (\Throwable $e) {
//                   DB::rollBack(); // Manually roll back on error
//                 Log::error("Template Build failed: " . $e->getMessage());
//                  return $response
//                             ->setError()
//                             ->withInput() // Add this line to flash input data
//                             ->setPreviousUrl(route('project_site.create'))
//                             ->setNextUrl(route('project_site.create'))
//                             ->setMessage(trans("Template build failed: " . $e->getMessage()));
//                 // throw new \Exception('Could not build template assets from npm run build command. Check logs.');
//             }

              
//             // Copy the built files
//             $buildDirName = $template->build_directory;
//             $source = "{$templateRoot}/{$buildDirName}";
//             $destination = public_path("domains/{$site->site_url}/public_html");

//             // 1. Check if source directory exists
//             if (!File::exists($source)) {
//                 DB::rollBack(); // Manually roll back on error
//                 Log::error("Build directory not found: {$source}");
//                  return $response
//                     ->setError()
//                     ->withInput() // Add this line to flash input data
//                     ->setPreviousUrl(route('project_site.create'))
//                     ->setNextUrl(route('project_site.create'))
//                     ->setMessage(trans($buildDirName. " Build directory missing in given template root directory. Did `npm run build` run?"));
//                 // throw new \Exception($buildDirName. " Build directory missing in given template root directory. Did `npm run build` run?");
//             }



//             // 2. Delete old destination (if exists)
//             if (File::exists($destination)) {
//                 if (!File::deleteDirectory($destination)) {
//                     DB::rollBack(); // Manually roll back on error
//                     Log::error("Failed to delete old directory: {$destination}");
//                     return $response
//                     ->setError()
//                     ->withInput() // Add this line to flash input data
//                     ->setPreviousUrl(route('project_site.create'))
//                     ->setNextUrl(route('project_site.create'))
//                     ->setMessage(trans("Could not clean up previous build files on selected domain destination folder."));
//                     // throw new \Exception("Could not clean up previous build files on selected domain destination folder.");
//                 }
//                 Log::info("Deleted old build files: {$destination}");
//             }

//             // 3. Copy new build files
//             if (!File::copyDirectory($source, $destination)) {
//                 DB::rollBack(); // Manually roll back on error
//                 Log::error("Failed to copy build files to: {$destination}");
//                 return $response
//                     ->setError()
//                     ->withInput() // Add this line to flash input data
//                     ->setPreviousUrl(route('project_site.create'))
//                     ->setNextUrl(route('project_site.create'))
//                     ->setMessage(trans("Template Build deployment failed in selected domain."));
//                     // throw new \Exception("Template Build deployment failed in selected domain.");
//             }


//             DB::commit();
//             // If everything succeeds, the transaction will automatically commit
//             return $response
//                 ->setPreviousUrl(route('project_site.index'))
//                 ->setNextUrl(route('project_site.edit', $site->id))
//                 ->setMessage(trans('core/base::notices.create_success_message'));

//         } catch (\Exception $e) {
//             DB::rollBack(); // Manually roll back on error
//             // The transaction will automatically roll back if any exception occurs
//             Log::error('Project site creation failed: ' . $e->getMessage());
            
//             return $response
//                 ->setError()
//                 ->withInput() // Add this line to flash input data
//                 ->setPreviousUrl(route('project_site.create'))
//                 ->setNextUrl(route('project_site.create'))
//                 ->setMessage(trans('An error occurred while creating the project site. Please try again.'));
//         }
//     });
// }



    public function store(ProjectSiteRequest $request, BaseHttpResponse $response)
{
    return DB::transaction(function () use ($request, $response) {
        try {
          
            $siteType = $request->input('site_type'); // 0 = Project, 1 = Community
            $projectId = $siteType == 0 ? $request->input('project_id') : null;
            $dubaiLocationId = $siteType == 1 ? $request->input('dubai_location_id') : null;

             // Validate unique combination depending on type
            $checkCaseQuery = ProjectSite::where('template_id', $request->input('template_id'));

            if ($siteType == 0 && $projectId) {
                $checkCaseQuery->where('project_id', $projectId);
            } elseif ($siteType == 1 && $dubaiLocationId) {
                $checkCaseQuery->where('dubai_location_id', $dubaiLocationId);
            }

            $checkCase = $checkCaseQuery->first();
     


            if ($checkCase) {
                $duplicateName = $siteType == 0 ? 'Project' : 'Community';
                return $response
                    ->setError()
                    ->withInput()
                    ->setPreviousUrl(route('project_site.create'))
                    ->setNextUrl(route('project_site.create'))
                    ->setMessage(trans("Given {$duplicateName} Already Added For Current Template"));
            }
        

            // Handle logo type
            if ($request->input('logo_type') == 1) {
                $logoText = $request->input('logo_text');
                $logoImage = null;
            } else {
                $logoText = null;
                $logoImage = $request->input('logo_image');
            }

            // Process amenities
            $amenities = $request->input('amenities');
            $uploadedAmenitiesFiles = $request->file('amenities.icon') ?: [];
            $finalAmenities = [
                'icon' => [],
                'amenity_id' => [],
                'subtitle' => [],
            ];

            foreach ($amenities['amenity_id'] as $index => $amenityId) {
                $iconPath = null;
                if (isset($uploadedAmenitiesFiles[$index]) && $uploadedAmenitiesFiles[$index]->isValid()) {
                    $file = $uploadedAmenitiesFiles[$index];
                    if ($file->isValid()) {
                        $iconPath = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('amenities_icons'), $iconPath);
                    }
                } elseif (!empty($amenities['existing_icon'][$index])) {
                    $iconPath = $amenities['existing_icon'][$index];
                }

                $finalAmenities['icon'][] = $iconPath;
                $finalAmenities['amenity_id'][] = $amenityId;
                $finalAmenities['subtitle'][] = $amenities['subtitle'][$index] ?? null;
            }
            $finalAmenitiesJSON = json_encode($finalAmenities);

            // Process community features
            $communityFeatures = $request->input('community_features');
            $uploadedCommunityFeatureFiles = $request->file('community_features.icon') ?: [];
            $finalCommunityFeatures = [
                'icon' => [],
                'feature_id' => [],
                'subtitle' => [],
            ];

            foreach ($communityFeatures['feature_id'] as $index => $featureId) {
                $iconPath2 = null;
                if (isset($uploadedCommunityFeatureFiles[$index]) && $uploadedCommunityFeatureFiles[$index]->isValid()) {
                    $file2 = $uploadedCommunityFeatureFiles[$index];
                    if ($file2->isValid()) {
                        $iconPath2 = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file2->getClientOriginalExtension();
                        $file2->move(public_path('community_feature_icons'), $iconPath2);
                    }
                } elseif (!empty($communityFeatures['existing_icon'][$index])) {
                    $iconPath2 = $communityFeatures['existing_icon'][$index];
                }

                $finalCommunityFeatures['icon'][] = $iconPath2;
                $finalCommunityFeatures['feature_id'][] = $featureId;
                $finalCommunityFeatures['subtitle'][] = $communityFeatures['subtitle'][$index] ?? null;
            }
            $finalCommunityFeaturesJSON = json_encode($finalCommunityFeatures);

            // Process secondary bullet points
            $secondary_bullet_points = $request->input('secondary_bullet_points');
            $uploadedSecondaryBulletFiles = $request->file('secondary_bullet_points.icon') ?: [];
            $finalSecBullets = [
                'icon' => [],
                'title' => [],
                'subtitle' => [],
            ];

            foreach ($secondary_bullet_points['title'] as $index => $title) {
                $subtitleSecBullets = $secondary_bullet_points['subtitle'][$index] ?? null;
                $existingFileSecBullets = $secondary_bullet_points['icon'][$index] ?? null;
                $fileNameSecBullets = $existingFileSecBullets;

                if (isset($uploadedSecondaryBulletFiles[$index]) && $uploadedSecondaryBulletFiles[$index]->isValid()) {
                    $file = $uploadedSecondaryBulletFiles[$index];
                    $fileNameSecBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('secondary_bullet_points_icons'), $fileNameSecBullets);
                }

                $finalSecBullets['icon'][] = $fileNameSecBullets;
                $finalSecBullets['title'][] = $title;
                $finalSecBullets['subtitle'][] = $subtitleSecBullets;
            }
            $finalSecBulletsJSON = json_encode($finalSecBullets);

            // Process tertiary bullet points
            $tertiary_bullet_points = $request->input('tertiary_bullet_points');
            $uploadedTertiaryBulletFiles = $request->file('tertiary_bullet_points.icon') ?: [];
            $finalTerBullets = [
                'icon' => [],
                'title' => [],
                'subtitle' => [],
            ];

            foreach ($tertiary_bullet_points['title'] as $index => $title) {
                $subtitleTerBullets = $tertiary_bullet_points['subtitle'][$index] ?? null;
                $existingFileTerBullets = $tertiary_bullet_points['icon'][$index] ?? null;
                $fileNameTerBullets = $existingFileTerBullets;

                if (isset($uploadedTertiaryBulletFiles[$index]) && $uploadedTertiaryBulletFiles[$index]->isValid()) {
                    $file = $uploadedTertiaryBulletFiles[$index];
                    $fileNameTerBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('tertiary_bullets_icons'), $fileNameTerBullets);
                }

                $finalTerBullets['icon'][] = $fileNameTerBullets;
                $finalTerBullets['title'][] = $title;
                $finalTerBullets['subtitle'][] = $subtitleTerBullets;
            }
            $finalTerBulletsJSON = json_encode($finalTerBullets);

            // Process quarternary bullet points
            $quarternary_bullet_points = $request->input('quarternary_bullet_points');
            $uploadedQuarternaryBulletFiles = $request->file('quarternary_bullet_points.icon') ?: [];
            $finalQuarBullets = [
                'icon' => [],
                'title' => [],
                'subtitle' => [],
            ];

            foreach ($quarternary_bullet_points['title'] as $index => $title) {
                $subtitleQuarBullets = $quarternary_bullet_points['subtitle'][$index] ?? null;
                $existingFileQuarBullets = $quarternary_bullet_points['icon'][$index] ?? null;
                $fileNameQuarBullets = $existingFileQuarBullets;

                if (isset($uploadedQuarternaryBulletFiles[$index]) && $uploadedQuarternaryBulletFiles[$index]->isValid()) {
                    $file = $uploadedQuarternaryBulletFiles[$index];
                    $fileNameQuarBullets = \Illuminate\Support\Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('quarternary_bullets_icons'), $fileNameQuarBullets);
                }

                $finalQuarBullets['icon'][] = $fileNameQuarBullets;
                $finalQuarBullets['title'][] = $title;
                $finalQuarBullets['subtitle'][] = $subtitleQuarBullets;
            }
            $finalQuarBulletsJSON = json_encode($finalQuarBullets);

            // Process location section bullets
            $location_section_bullets = $request->input('location_section_bullets');
            $finalLocationBullets = [
                'title' => [],
                'subtitle' => [],
            ];

            foreach ($location_section_bullets['title'] as $index => $title) {
                $subtitleLocationBullets = $location_section_bullets['subtitle'][$index] ?? null;
                $finalLocationBullets['title'][] = $title;
                $finalLocationBullets['subtitle'][] = $subtitleLocationBullets;
            }
            $finalLocationBulletsJSON = json_encode($finalLocationBullets);


            

            // Create the project site record
            $site = ProjectSite::create([
                'site_type' => $siteType, // <-- add this line
                'project_id' => $projectId,
                'dubai_location_id' => $dubaiLocationId,
                'template_id' => $request->input('template_id'),
                'site_url' => $request->input('site_url'),
           
                'launch_date' => $request->input('launch_date'),
                'heading' => $request->input('heading'),
                'sub_title' => $request->input('sub_title'),
                'end_date' => $request->input('end_date'),
                'whatsapp_number' => $request->input('whatsapp_number'),
                'email' => $request->input('email'),
                'phone_number' => $request->input('phone_number'),
                'logo_type' => $request->input('logo_type'),
                'logo_text' => $logoText,
                'logo_image' => $logoImage,
                'secondary_title' => $request->input('secondary_title'),
                'secondary_description' => $request->input('secondary_description'),
                'amenities_title' => $request->input('amenities_title'),
                'amenities_description' => $request->input('amenities_description'),
                'community_features_title' => $request->input('community_features_title'),
                'community_features_description' => $request->input('community_features_description'),
                'tertiary_title' => $request->input('tertiary_title'),
                'tertiary_description' => $request->input('tertiary_description'),
                'quarternary_title' => $request->input('quarternary_title'),
                'quarternary_description' => $request->input('quarternary_description'),
                'footer_description' => $request->input('footer_description'),
                'footer_line' => $request->input('footer_line'),
                'facebook' => $request->input('facebook'),
                'twitter' => $request->input('twitter'),
                'instagram' => $request->input('instagram'),
                'linkedin' => $request->input('linkedin'),
                'address' => $request->input('address'),
                'video' => $request->input('video'),
                'secondary_image_one' => $request->input('secondary_image_one'),
                'secondary_image_two' => $request->input('secondary_image_two'),
                'secondary_image_three' => $request->input('secondary_image_three'),
                'secondary_image_four' => $request->input('secondary_image_four'),
                'tertiary_banner_image' => $request->input('tertiary_banner_image'),
                'quarternary_banner_image' => $request->input('quarternary_banner_image'),
                'header_banner_image' => $request->input('header_banner_image'),
                'community_feature_banner_image' => $request->input('community_feature_banner_image'),
                'properties_section_title' => $request->input('properties_section_title'),
                'properties_section_description' => $request->input('properties_section_description'),
                'location_section_title' => $request->input('location_section_title'),
                'location_section_description' => $request->input('location_section_description'),
                'amenities' => $finalAmenitiesJSON,
                'secondary_bullet_points' => $finalSecBulletsJSON,
                'community_features' => $finalCommunityFeaturesJSON,
                'tertiary_bullet_points' => $finalTerBulletsJSON,
                'quarternary_bullet_points' => $finalQuarBulletsJSON,
                'location_section_bullets' => $finalLocationBulletsJSON,
                'images' => json_encode($request->input('images', [])),
                'faqs' => json_encode($request->input('faqs', [])),
            ]);

             

            // -------------------------------
            // Dispatch the long-running job
            // -------------------------------
            // DeployProjectSite job will perform:
            //  - .env creation/update
            //  - npm run build
            //  - copy build dir to destination
            // If the job fails, it will delete the $site record to mimic original rollback.
            DeployProjectSite::dispatch($site->id)->onQueue('deployments');
            
            DB::commit();
        
            return $response
                    ->setPreviousUrl(route('project_site.index'))
                    ->setNextUrl(route('project_site.edit', $site->id))
                    ->setMessage(trans('Project Site Is Being Published in BackGround...'));
                    

        } catch (\Exception $e) {
            DB::rollBack(); // Manually roll back on error
            // The transaction will automatically roll back if any exception occurs
            Log::error('Project site creation failed: ' . $e->getMessage());
            
            return $response
                ->setError()
                ->withInput() // Add this line to flash input data
                ->setPreviousUrl(route('project_site.create'))
                ->setNextUrl(route('project_site.create'))
                ->setMessage(trans('An error occurred while creating the project site. Please try again.'));
        }
    });
}




      public function destroy($id, Request $request, BaseHttpResponse $response)
    {
        try {
            $projectSite = $this->projectSiteRepository->findOrFail($id);
            $this->projectSiteRepository->delete($projectSite);

            event(new DeletedContentEvent(PROJECT_SITE_MODULE_SCREEN_NAME, $request, $projectSite));

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.cannot_delete'));
        }
    }


    /**
     * @param $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, Request $request, FormBuilder $formBuilder)
    {
        $projectSite = $this->projectSiteRepository->findOrFail($id);

        page_title()->setTitle(trans('Edit Project Site') . ' "' . $projectSite->id . '"');

        event(new BeforeEditContentEvent($request, $projectSite));
   
        return $formBuilder->create(ProjectSiteForm::class, ['model' => $projectSite])->renderForm();
    }

    /**
     * @param DubaiLocationRequest $request
     * @param int $id
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function update(DubaiLocationRequest $request, $id, BaseHttpResponse $response)
    {
        $dubaiLocation = $this->dubaiLocationRepository->findOrFail($id);

        $dubaiLocation->fill($request->input());

        // $request->merge(['banner_image' => json_encode($request->input('banner_image', []))]);
        if($request->input('banner_image')){
            $request->merge(['banner_image' => json_encode($request->input('banner_image'))]);
        }
    


        $this->dubaiLocationRepository->createOrUpdate($dubaiLocation);


        event(new UpdatedContentEvent(DUBAI_LOCATION_MODULE_SCREEN_NAME, $request, $dubaiLocation));

        return $response
            ->setPreviousUrl(route('dubai_location.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    /**
     * @param Request $request
     * @param int $id
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
  

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws Exception
     */
    public function deletes(Request $request, BaseHttpResponse $response)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.no_select'));
        }

        foreach ($ids as $id) {
            $dubaiLocation = $this->dubaiLocationRepository->findOrFail($id);
            $this->dubaiLocationRepository->delete($dubaiLocation);

            event(new DeletedContentEvent(DUBAI_LOCATION_MODULE_SCREEN_NAME, $request, $dubaiLocation));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
