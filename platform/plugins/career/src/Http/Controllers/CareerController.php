<?php

namespace Botble\Career\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\Career\Http\Requests\CareerRequest;
use Botble\Career\Http\Requests\CareerApplicantRequest;
use Botble\Career\Repositories\Interfaces\CareerInterface;
use Botble\Career\Repositories\Interfaces\CareerApplicantInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Exception;
use Botble\Career\Tables\CareerTable;
use Botble\Career\Tables\CareerApplicantsTable;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Career\Forms\CareerForm;
use Botble\Base\Forms\FormBuilder;
use EmailHandler;

class CareerController extends BaseController
{
    
    /**
     * @var CareerInterface
     */
    protected $careerRepository;
    protected $careerApplicantRepository;

    /**
     * CareerController constructor.
     * @param CareerInterface $careerRepository
     */
    public function __construct(CareerInterface $careerRepository, CareerApplicantInterface $careerApplicantRepository )
    {
        $this->careerRepository = $careerRepository;
        $this->careerApplicantRepository = $careerApplicantRepository;
    }

    /**
     * Display all careers
     * @param CareerTable $dataTable
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * @throws \Throwable
     */
    public function index(CareerTable $table)
    {

        page_title()->setTitle(trans('plugins/career::career.name'));

        return $table->renderTable();
    }
    public function applicants(CareerApplicantsTable $table)
    {

        page_title()->setTitle(trans('plugins/career::career.name'));

        return $table->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/career::career.create'));

        return $formBuilder->create(CareerForm::class)->renderForm();
    }

    /**
     * Insert new Career into database
     *
     * @param CareerRequest $request
     * @return BaseHttpResponse
     */
    public function store(CareerRequest $request, BaseHttpResponse $response)
    {
        $career = $this->careerRepository->createOrUpdate($request->input());

        event(new CreatedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));

        return $response
        ->setPreviousUrl(route('career.index'))
        ->setNextUrl(route('career.edit', $career->id))
        ->setMessage(trans('core/base::notices.create_success_message'));
    }

    /**
     * @param CareerApplicantRequest $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws \Throwable
     */
    public function postApplyJob(CareerApplicantRequest $request, BaseHttpResponse $response)
    {
        try {
            $contact = $this->careerApplicantRepository->getModel();
        $contact->fill($request->input());
        /**/
            /*

            try {

            $result = RvMedia::handleUpload($request->file('cv_file'), 0, 'careerapplicants');

            if ($result['error'] != false) {
                return $response->setError()->setMessage($result['message']);
            }

            // $avatarData = json_decode($request->input('avatar_data'));

            $file = $result['data'];

            $contact->cv_file = $file->id;*/
// postAvatar()

        /*} catch (Exception $exception) {
            return $response
            ->setError()
            ->setMessage($exception->getMessage());
        }*/

        $file = $request->file('cv_file');
        if(!$file->isValid()) {
            return response()->json(['invalid_file_upload'], 400);
        }
        $path = public_path() . '/applicants/';
        $rand = rand(10,1000);
        $filename = 'CV_'.$rand.'.'.$file->getClientOriginalExtension();
        $file->move($path, $filename );
        $contact->cv_file = 'applicants/'.$filename;
        $this->careerApplicantRepository->createOrUpdate($contact);

        EmailHandler::setModule(CAREER_MODULE_SCREEN_NAME)
        ->setVariableValues([
            'candidate_name'    => $contact->name ?? 'N/A',
            'candidate_subject' => $contact->subject ?? 'N/A',
            'candidate_email'   => $contact->email ?? 'N/A',
            'candidate_phone'   => $contact->phone ?? 'N/A',
            'candidate_address' => $contact->message ?? 'N/A',
            'candidate_content' => $contact->content ?? 'N/A',
        ])
        ->sendUsingTemplate('notice');

        return $response->setMessage('Applied for the position successfully');
    } catch (Exception $exception) {
        info($exception->getMessage());
        return $response
        ->setError()
        ->setMessage($exception->getMessage().'There was an error in applying for job. Please try again later.');
    }
}



    /**
     * Show edit form
     *
     * @param $id
     * @param Request $request
     * @param FormBuilder $formBuilder
     * @return string
     */
    public function edit($id, FormBuilder $formBuilder, Request $request)
    {
        $career = $this->careerRepository->findOrFail($id);

        event(new BeforeEditContentEvent($request, $career));

        page_title()->setTitle(trans('plugins/career::career.edit') . ' "' . $career->name . '"');

        return $formBuilder->create(CareerForm::class, ['model' => $career])->renderForm();
    }

    /**
     * @param $id
     * @param CareerRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, CareerRequest $request, BaseHttpResponse $response)
    {
        $career = $this->careerRepository->findOrFail($id);

        $career->fill($request->input());

        $this->careerRepository->createOrUpdate($career);

        event(new UpdatedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));

        return $response
        ->setPreviousUrl(route('career.index'))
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
            $career = $this->careerRepository->findOrFail($id);

            $this->careerRepository->delete($career);

            event(new DeletedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));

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
     * @return BaseHttpResponse
     */
    public function destroyApplicant(Request $request, $id, BaseHttpResponse $response)
    {
        try {
            $career = $this->careerApplicantRepository->findOrFail($id);

            $this->careerApplicantRepository->delete($career);

            event(new DeletedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));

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
            $career = $this->careerRepository->findOrFail($id);
            $this->careerRepository->delete($career);
            event(new DeletedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }

    /**
     * @param Request $request
     * @param BaseHttpResponse $response
     * @return BaseHttpResponse
     * @throws Exception
     */
    public function deletesApplicants(Request $request, BaseHttpResponse $response)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return $response
            ->setError()
            ->setMessage(trans('core/base::notices.no_select'));
        }

        foreach ($ids as $id) {
            $career = $this->careerApplicantRepository->findOrFail($id);
            $this->careerApplicantRepository->delete($career);
            event(new DeletedContentEvent(CAREER_MODULE_SCREEN_NAME, $request, $career));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
