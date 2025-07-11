<?php

namespace Botble\RealEstate\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\RealEstate\Http\Requests\ConsultRequest;
use Botble\RealEstate\Repositories\Interfaces\ConsultInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Exception;
use Botble\RealEstate\Tables\ConsultTable;
use Botble\RealEstate\Tables\EmailTable;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\RealEstate\Forms\ConsultForm;
use Botble\Base\Forms\FormBuilder;
use Illuminate\View\View;
use Throwable;

class EmailManagementController extends BaseController
{

  
    private $apiBaseUrl = 'https://api.hostinger.com/v1';
    private $accessToken;


    public function __construct()
    {
        $this->accessToken = env('HOSTINGER_API_TOKEN');
        if (empty($this->accessToken)) {
            abort(500, 'Hostinger API token is not configured');
        }
    }

   
    public function index(EmailTable $table)
    {

        page_title()->setTitle(trans('Email Management'));

        // Fetch emails from Hostinger API and pass to table
        try {
           
            $emails = $this->fetchEmailsFromHostinger();
             dd($emails);
            $table->setEmailData($emails);
            
            return $table->renderTable();
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to fetch emails: ' . $e->getMessage());
        }
    }

     private function fetchEmailsFromHostinger()
    {
        $apiToken = env('HOSTINGER_API_TOKEN');
        $url = 'https://api.hostinger.com/v1/emails';
           
        // Add Cloudflare bypass headers
        $headers = [
            "Authorization: Bearer {$apiToken}",
            "Accept: application/json",
            "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36"
        ];


        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,  // Critical for Cloudflare
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYHOST => 2,     // Enable SSL verification
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_ENCODING => 'gzip'        // Handle compressed responses
        ]);
        

        // Proxy support (if needed)
        if (env('USE_PROXY')) {
            curl_setopt($ch, CURLOPT_PROXY, env('PROXY_URL'));
        }


        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
          
        if ($httpCode >= 400 || curl_errno($ch)) {
            throw new \Exception("API Error: " . ($response ?: curl_error($ch)));
        }
        
        curl_close($ch);
        
    

        return json_decode($response, true)['data'] ?? [];
    }


    public function edit($id, FormBuilder $formBuilder, Request $request)
    {
        $consult = $this->consultRepository->findOrFail($id, ['project', 'property']);

        event(new BeforeEditContentEvent($request, $consult));

        page_title()->setTitle(trans('plugins/real-estate::consult.edit') . ' "' . $consult->name . '"');

        return $formBuilder->create(ConsultForm::class, ['model' => $consult])->renderForm();
    }

    /**
     * @param $id
     * @param ConsultRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, ConsultRequest $request, BaseHttpResponse $response)
    {
        $consult = $this->consultRepository->findOrFail($id);

        $consult->fill($request->input());

        $this->consultRepository->createOrUpdate($consult);

        event(new UpdatedContentEvent(CONSULT_MODULE_SCREEN_NAME, $request, $consult));

        return $response
            ->setPreviousUrl(route('consult.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return BaseHttpResponse
     */
    public function destroy(Request $request, $id, BaseHttpResponse $response)
    {
        try {
            $consult = $this->consultRepository->findOrFail($id);

            $this->consultRepository->delete($consult);

            event(new DeletedContentEvent(CONSULT_MODULE_SCREEN_NAME, $request, $consult));

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage(trans('core/base::notices.cannot_delete'));
        }
    }

  
}
