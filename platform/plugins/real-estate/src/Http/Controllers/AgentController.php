<?php

namespace Botble\RealEstate\Http\Controllers;

use Botble\Base\Events\BeforeEditContentEvent;
use Botble\RealEstate\Http\Requests\AgentRequest;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Exception;
use Botble\RealEstate\Tables\AgentTable;
use Botble\Base\Events\CreatedContentEvent;
use Botble\Base\Events\DeletedContentEvent;
use Botble\Base\Events\UpdatedContentEvent;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\RealEstate\Forms\AgentForm;
use Botble\Base\Forms\FormBuilder;
use Illuminate\View\View;
use Throwable;
use Hash;
use Botble\RealEstate\Models\Agent;

class AgentController extends BaseController
{
    /**
     * @var AgentInterface
     */
    protected $agentRepository;

    /**
     * AgentController constructor.
     * @param AgentInterface $agentRepository
     */

    public function __construct(AgentInterface $agentRepository)
    {
        $this->agentRepository = $agentRepository;
    }

    /**
     * Display all agents
     * @param AgentTable $dataTable
     * @return Factory|View
     * @throws Throwable
     */

    public function index(AgentTable $table)
    {

        page_title()->setTitle(trans('plugins/real-estate::agent.name'));

        return $table->renderTable();
    }

    /**
     * @param FormBuilder $formBuilder
     * @return string
     */

    public function create(FormBuilder $formBuilder)
    {
        page_title()->setTitle(trans('plugins/real-estate::agent.create'));

        return $formBuilder->create(AgentForm::class)->renderForm();
    }

    /**
     * Insert new Agent into database
     *
     * @param AgentRequest $request
     * @return BaseHttpResponse
     */
    public function store(AgentRequest $request, BaseHttpResponse $response)
    {
         if ($request->has('username') && $request->has('password')) {

                $check = Agent::where('username',$request->input('username'))->first();
                if(!empty($check)){

                    return $response->setMessage('Username Exists!');

                }

         }

        $agent = $this->agentRepository->createOrUpdate($request->input());


        if ($request->has('username') && $request->has('password')) {
            $this->agentRepository->update(['id' => $agent->id], [
                'username' => $request->input('username'),
                'password' => Hash::make($request->input('password')),
            ]);

/*            if ($this->activateUserService->activate($user) && $request->input('role_id')) {
                $role = $this->roleRepository->findById($request->input('role_id'));

                if (!empty($role)) {
                    $role->users()->attach($user->id);
                    event(new RoleAssignmentEvent($role, $user));
                }
            }*/
        }

        event(new CreatedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $agent));

        return $response
            ->setPreviousUrl(route('agent.index'))
            ->setNextUrl(route('agent.edit', $agent->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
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
        $agent = $this->agentRepository->findOrFail($id);

        event(new BeforeEditContentEvent($request, $agent));

        page_title()->setTitle(trans('plugins/real-estate::agent.edit') . ' "' . $agent->name . '"');

        return $formBuilder->create(AgentForm::class, ['model' => $agent])->renderForm();
    }

    /**
     * @param $id
     * @param AgentRequest $request
     * @return BaseHttpResponse
     */
    public function update($id, AgentRequest $request, BaseHttpResponse $response)
    {
        $agent = $this->agentRepository->findOrFail($id);

        $agent->fill($request->input());

        $this->agentRepository->createOrUpdate($agent);

        event(new UpdatedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $agent));

        return $response
            ->setPreviousUrl(route('agent.index'))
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
            $agent = $this->agentRepository->findOrFail($id);

            $this->agentRepository->delete($agent);

            event(new DeletedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $agent));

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
            $agent = $this->agentRepository->findOrFail($id);
            $this->agentRepository->delete($agent);
            event(new DeletedContentEvent(INVESTOR_MODULE_SCREEN_NAME, $request, $agent));
        }

        return $response->setMessage(trans('core/base::notices.delete_success_message'));
    }
}
