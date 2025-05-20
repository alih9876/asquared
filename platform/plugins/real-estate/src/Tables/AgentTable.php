<?php

namespace Botble\RealEstate\Tables;

use Auth;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\RealEstate\Repositories\Interfaces\AgentInterface;
use Botble\Table\Abstracts\TableAbstract;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Throwable;
use Yajra\DataTables\DataTables;
use Botble\RealEstate\Models\Agent;

class AgentTable extends TableAbstract
{

    /**
     * @var bool
     */
    protected $hasActions = true;

    /**
     * @var bool
     */
    protected $hasFilter = true;

    /**
     * AgentTable constructor.
     * @param DataTables $table
     * @param UrlGenerator $urlDevTool
     * @param AgentInterface $agentRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlDevTool, AgentInterface $agentRepository)
    {
        $this->repository = $agentRepository;
        $this->setOption('id', 'table-plugins-agent');
        parent::__construct($table, $urlDevTool);

        if (!Auth::user()->hasAnyPermission(['agent.edit', 'agent.destroy'])) {
            $this->hasOperations = false;
            $this->hasActions = false;
        }
    }

    /**
     * Display ajax response.
     *
     * @return JsonResponse
     * @since 2.1
     */
    public function ajax()
    {
        $data = $this->table
            ->eloquent($this->query())
            ->editColumn('name', function ($item) {
                if (!Auth::user()->hasPermission('agent.edit')) {
                    return $item->name;
                }
                return anchor_link(route('agent.edit', $item->id), $item->name);
            })
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('created_at', function ($item) {
                return date_from_database($item->created_at, config('core.base.general.date_format.date'));
            });
            //->editColumn('status', function ($item) {
              //  return $item->status->toHtml();
            //});

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('agent.edit', 'agent.destroy', $item);
            })
            ->escapeColumns([])
            ->make(true);
    }

    /**
     * Get the query object to be processed by table.
     *
     * @return \Illuminate\Database\Query\Builder|Builder
     * @since 2.1
     */
    public function query()
    {

        $model = $this->repository->getModel();
        $query = $model->select([
            'agents.id',
            'agents.name',
            'agents.title',
            'agents.group',
            'agents.created_at',
            'agents.status',
        ]);

        return $this->applyScopes(apply_filters(BASE_FILTER_TABLE_QUERY, $query, $model));
    }

    /**
     * @return array
     * @since 2.1
     */
    public function columns()
    {
        return [
            'id'         => [
                'name'  => 'agents.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'name'       => [
                'name'  => 'agents.name',
                'title' => trans('core/base::tables.name'),
                'class' => 'text-left',
            ],
            'title'       => [
                'name'  => 'agents.title',
                'title' => trans('core/base::tables.title'),
                'class' => 'text-left',
            ],
            'group'       => [
                'name'  => 'agents.group',
                'title' => 'Group',
                'class' => 'text-left',
            ],
            'created_at' => [
                'name'  => 'agents.created_at',
                'title' => trans('core/base::tables.created_at'),
                'width' => '100px',
            ],
            'status'     => [
                'name'  => 'agents.status',
                'title' => trans('core/base::tables.status'),
                'width' => '100px',
            ],
        ];
    }

    /**
     * @return array
     * @throws Throwable
     * @since 2.1
     */
    public function buttons()
    {
        $buttons = $this->addCreateButton(route('agent.create'), 'agent.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, Agent::class);
    }

    /**
     * @return array
     * @throws Throwable
     */
    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('agent.deletes'), 'agent.destroy', parent::bulkActions());
    }

    /**
     * @return array
     */
    public function getBulkChanges(): array
    {
        return [
            'agents.name'       => [
                'title'    => trans('core/base::tables.name'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
            'agents.status'     => [
                'title'    => trans('core/base::tables.status'),
                'type'     => 'select',
                'choices'  => BaseStatusEnum::labels(),
                'validate' => 'required|in:' . implode(',', BaseStatusEnum::values()),
            ],
            'agents.created_at' => [
                'title' => trans('core/base::tables.created_at'),
                'type'  => 'date',
            ],
        ];
    }
}
