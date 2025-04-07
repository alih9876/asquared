<?php

namespace Botble\Career\Tables;

use Auth;
use Botble\Base\Enums\BaseStatusEnum;
use Botble\Career\Repositories\Interfaces\CareerApplicantInterface;
use Botble\Table\Abstracts\TableAbstract;
use Illuminate\Contracts\Routing\UrlGenerator;
use Yajra\DataTables\DataTables;

class CareerApplicantsTable extends TableAbstract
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
     * CareerTable constructor.
     * @param DataTables $table
     * @param UrlGenerator $urlDevTool
     * @param CareerApplicantInterface $careerRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlDevTool, CareerApplicantInterface $careerRepository)
    {
        $this->repository = $careerRepository;
        $this->setOption('id', 'table-plugins-career-applicants');
        parent::__construct($table, $urlDevTool);

        if (!Auth::user()->hasAnyPermission(['career.edit', 'career.destroy'])) {
            $this->hasOperations = false;
            $this->hasActions = false;
        }
    }

    /**
     * Display ajax response.
     *
     * @return \Illuminate\Http\JsonResponse
     * @since 2.1
     */
    public function ajax()
    {
        $data = $this->table
            ->eloquent($this->query())
            ->editColumn('name', function ($item) {
                return $item->name;
            })
            ->editColumn('career', function ($item) {
                // $career = $item->career();
                return $item->career->name;
            })
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('phone', function ($item) {
                return $item->phone;
            })
            ->editColumn('sales_exp', function ($item) {
                return $item->sales_exp;
            })
            ->editColumn('degree', function ($item) {
                return $item->degree;
            })
            ->editColumn('valid_license', function ($item) {
                return $item->valid_license;
            })
            ->editColumn('email', function ($item) {
                return $item->email;
            })
            ->editColumn('cover', function ($item) {
                return $item->cover;
            })
            ->editColumn('cv_file', function ($item) {
                return   anchor_link(url('/').'/'.$item->cv_file, 'Download');
            })
            ->editColumn('created_at', function ($item) {
                return date_from_database($item->created_at, config('core.base.general.date_format.date'));
            });

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
        ->addColumn('operations', function ($item) {
                return table_actions('', 'career.destroyApplicant', $item);
            })
            ->escapeColumns([])
            ->make(true);
    }

    /**
     * Get the query object to be processed by table.
     *
     * @return \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder
     * @since 2.1
     */
    public function query()
    {
        $model = $this->repository->getModel();
        $query = $model->select([
            'careerapplicants.id',
            'careerapplicants.name',
            'careerapplicants.phone',
            'careerapplicants.email',
            'careerapplicants.career_id',
            'careerapplicants.cover',
            'careerapplicants.sales_exp',
            'careerapplicants.degree',
            'careerapplicants.valid_license',
            'careerapplicants.cv_file',
            'careerapplicants.created_at',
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
            'id' => [
                'name' => 'careerapplicants.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'name' => [
                'name' => 'careerapplicants.name',
                'title' => trans('core/base::tables.name'),
                'class' => 'text-left',
            ],
            'career' => [
                'name' => 'careerapplicants.career',
                'title' => 'Job',
                'class' => 'text-left',
            ],
            'created_at' => [
                'name' => 'careerapplicants.created_at',
                'title' => 'Applied On',
                'width' => '100px',
            ],
            'email' => [
                'name' => 'careerapplicants.email',
                'title' => 'Email',
                'width' => '100px',
            ],
            'phone' => [
                'name' => 'careerapplicants.phone',
                'title' => 'Phone',
                'width' => '100px',
            ],
            'sales_exp' => [
                'name' => 'careerapplicants.sales_exp',
                'title' => 'Sales Exp',
                'width' => '100px',
            ],
            'degree' => [
                'name' => 'careerapplicants.degree',
                'title' => 'Att. Degree',
                'width' => '100px',
            ],
            'valid_license' => [
                'name' => 'careerapplicants.valid_license',
                'title' => 'Valid License',
                'width' => '100px',
            ],
            'cover' => [
                'name' => 'careerapplicants.cover',
                'title' => 'Cover',
                'width' => '100px',
            ],
            'cv_file' => [
                'name' => 'careerapplicants.cv_file',
                'title' => 'CV',
                'width' => '30px',
            ],
        ];
    }

    /**
     * @return array
     * @since 2.1
     * @throws \Throwable
     */
    public function buttons()
    {
        $buttons = [];//$this->addCreateButton(route('career.create'), 'career.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, CAREER_MODULE_SCREEN_NAME);
    }

    /**
     * @return array
     * @throws \Throwable
     */
    public function bulkActions(): array
    {
        return [];//$this->addDeleteAction(route('career.deletes'), 'career.destroy', parent::bulkActions());
    }

    /**
     * @return array
     */
    public function getBulkChanges(): array
    {
        return [
            /*'careers.name' => [
                'title'    => trans('core/base::tables.name'),
                'type'     => 'text',
                'validate' => 'required|max:120',
                'callback' => 'getNames',
            ],
            'careers.status' => [
                'title'    => trans('core/base::tables.status'),
                'type'     => 'select',
                'choices'  => BaseStatusEnum::labels(),
                'validate' => 'required|in:' . implode(',', BaseStatusEnum::values()),
            ],
            'careers.created_at' => [
                'title' => trans('core/base::tables.created_at'),
                'type'  => 'date',
            ],*/
        ];
    }

    /**
     * @return array
     */
    public function getNames()
    {
        return $this->repository->pluck('careerapplicants.name', 'careerapplicants.id');
    }
}
