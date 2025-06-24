<?php

namespace Botble\RealEstate\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Forms\FormBuilder;
use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\RealEstate\Forms\ProjectForm;
use Botble\RealEstate\Http\Requests\ProjectRequest;
use Botble\RealEstate\Forms\DubaiLocationForm;
use Botble\RealEstate\Http\Requests\DubaiLocationRequest;
use Botble\RealEstate\Forms\ProjectSiteForm;
use Botble\RealEstate\Http\Requests\ProjectSiteRequest;
use Botble\RealEstate\Repositories\Interfaces\FeatureInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\RealEstate\Repositories\Interfaces\DubaiLocationInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectSiteInterface;
// use Botble\RealEstate\Tables\ProjectTable;
use Botble\RealEstate\Tables\DubaiLocationTable;
use Botble\RealEstate\Tables\ProjectSiteTable;
use Exception;
use Illuminate\Http\JsonResponse;
// use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\ProjectSite;
use Illuminate\Http\Request;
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
        page_title()->setTitle(trans('Project Sites'));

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

    /**
     * @param DubaiLocationRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     */
    public function store(DubaiLocationRequest $request, BaseHttpResponse $response)
    {
        $request->merge(['banner_image' => json_encode($request->input('banner_image', null))]);

    
        $dubaiLocation = $this->dubaiLocationRepository->createOrUpdate($request->input());

        event(new CreatedContentEvent(DUBAI_LOCATION_MODULE_SCREEN_NAME, $request, $dubaiLocation));

        return $response
            ->setPreviousUrl(route('dubai_location.index'))
            ->setNextUrl(route('dubai_location.edit', $dubaiLocation->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    /**
     * @param $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, Request $request, FormBuilder $formBuilder)
    {
        $dubaiLocation = $this->dubaiLocationRepository->findOrFail($id);

        page_title()->setTitle(trans('Edit Dubai Location') . ' "' . $dubaiLocation->city . '"');

        event(new BeforeEditContentEvent($request, $dubaiLocation));

        return $formBuilder->create(DubaiLocationForm::class, ['model' => $dubaiLocation])->renderForm();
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
    public function destroy($id, Request $request, BaseHttpResponse $response)
    {
        try {
            $dubaiLocation = $this->dubaiLocationRepository->findOrFail($id);
            $this->dubaiLocationRepository->delete($dubaiLocation);

            event(new DeletedContentEvent(DUBAI_LOCATION_MODULE_SCREEN_NAME, $request, $dubaiLocation));

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.cannot_delete'));
        }
    }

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
