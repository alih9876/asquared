<?php

namespace Botble\RealEstate\Tables;

use Botble\RealEstate\Enums\ProjectStatusEnum;
use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\Investor;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\Category;
use Botble\RealEstate\Models\Agent;
use Illuminate\Support\Arr;
use Botble\RealEstate\Repositories\Interfaces\ProjectInterface;
use Botble\Table\Abstracts\TableAbstract;
use Html;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Throwable;
use Yajra\DataTables\DataTables;

class ProjectTable extends TableAbstract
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
     * TagTable constructor.
     * @param DataTables $table
     * @param UrlGenerator $urlGenerator
     * @param ProjectInterface $projectRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlGenerator, ProjectInterface $projectRepository)
    {
        $this->repository = $projectRepository;
        $this->setOption('id', 'table-plugins-real-estate-projects');
        parent::__construct($table, $urlGenerator);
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
                return anchor_link(route('project.edit', $item->id), $item->name);
            })
            ->editColumn('image', function ($item) {
                
                // return Html::image(get_object_image($item->image, 'thumb'), $item->name, ['width' => 50]);
                return Html::image(get_object_image($item->image), $item->name, ['width' => 50]);
            })
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('status', function ($item) {
                return $item->status->toHtml();
            });

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('project.edit', 'project.destroy', $item);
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
            're_projects.id',
            're_projects.name',
            're_projects.images',
            're_projects.status',
            're_projects.investor_id',
            're_projects.dubai_location_id',
            're_projects.category_id',
            're_projects.agent_id',
            're_projects.price_from',
        ])
            ->leftJoin('re_investors', 're_investors.id', '=', 're_projects.investor_id')
            ->leftJoin('re_dubai_locations', 're_dubai_locations.id', '=', 're_projects.dubai_location_id')
            ->leftJoin('re_categories', 're_categories.id', '=', 're_projects.category_id')
            ->leftJoin('agents', 'agents.id', '=', 're_projects.agent_id');

             return $this->applyScopes(apply_filters(BASE_FILTER_TABLE_QUERY, $query, $model));    
    }



    /**
     * Apply filter conditions for custom filters.
     */
    // public function applyFilterCondition($query, $filter, $value)
    // {
    //     switch ($filter) {
    //         case 'investor_id':
    //             return $query->where('re_projects.investor_id', $value);
    //         case 'dubai_location_id':
    //             return $query->where('re_projects.dubai_location_id', $value);
    //         case 'category_id':
    //             return $query->where('re_projects.category_id', $value);
    //         case 'agent_id':
    //             return $query->where('re_projects.agent_id', $value);
    //         case 'price_from':
    //             if ($value !== null) {
    //                 return $query->where('re_projects.price', '>=', $value);
    //             }
    //             return $query;
    //         default:
    //             return parent::applyFilterCondition($query, $filter, $value);
    //     }
    // }

  
    /**
     * Apply filter conditions for custom filters.
     */
    public function applyFilterCondition($query, string $key, string $operator, ?string $value)
    {
        // Extract the actual column name if it contains a dot
        if (strpos($key, '.') !== -1) {
            $key = Arr::last(explode('.', $key));
        }
      
        // Handle custom filter keys
        switch ($key) {
            case 'investor_id':
            case 'dubai_location_id':
            case 'category_id':
            case 'agent_id':
              
                if ($operator === 'like' || $operator === '>' || $operator === '<') {
                    $operator = '=';
                    // $query = $query->where('re_projects.' . $key, $operator, '%' . $value . '%');
                    $query = $query->where('re_projects.' . $key, $operator, $value);
                } else {
                    $query = $query->where('re_projects.' . $key, $operator, $value);
                }
                break;
            case 'price_from':
                if ($operator === 'like') {
                    $query = $query->where('re_projects.price_from', $operator, '%' . $value . '%');
                } else {
                    if ($operator !== '=') {
                        $value = (float)$value;
                    }
                    $query = $query->where('re_projects.price_from', $operator, $value);
                }
                break;
            case 'created_at':
            case 'updated_at':
                $value = Carbon::createFromFormat(config('core.base.general.date_format.date'), $value)->toDateString();
                $query = $query->whereDate($key, $operator, $value);
                break;
            default:
              
            
                if ($operator === 'like') {
                    $query = $query->where('re_projects.' . $key, $operator, '%' . $value . '%');
                    break;
                }

                if ($operator !== '=') {
                    if($key === 'name' || $key === 'status'){
                    }
                    else{
                        $value = (float)$value;
                    }
                    
                }
               
                $query = $query->where('re_projects.' . $key, $operator, $value);
        }

        return $query;
    }






   
    /**
     * @return array
     * @since 2.1
     */
    public function columns()
    {
        return [
            'id'     => [
                'name'  => 're_projects.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'image'  => [
                'name'  => 're_projects.image',
                'title' => trans('core/base::tables.image'),
                'width' => '60px',
            ],
            'name'   => [
                'name'  => 're_projects.name',
                'title' => trans('core/base::tables.name'),
                'class' => 'text-left',
            ],
            'status' => [
                'name'  => 're_projects.status',
                'title' => trans('core/base::tables.status'),
                'width' => '100px',
            ],
        ];
    }

    /**
     * @return array
     *
     * @throws Throwable
     * @since 2.1
     */
    public function buttons()
    {
        $buttons = $this->addCreateButton(route('project.create'), 'project.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, Project::class);
    }

    /**
     * @return array
     * @throws Throwable
     */
    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('project.deletes'), 'project.destroy', parent::bulkActions());
    }

    /**
     * @return mixed
     */
    public function getBulkChanges(): array
    {
        return [
            're_projects.name'   => [
                'title'    => trans('core/base::tables.name'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
            're_projects.status' => [
                'title'    => trans('core/base::tables.status'),
                'type'     => 'select',
                'choices'  => ProjectStatusEnum::labels(),
                'validate' => 'required|' . Rule::in(ProjectStatusEnum::values()),
            ],
            'investor_id' => [
                'title'   => trans('Developer'),
                'type'    => 'select',
                'choices' => Investor::where('status', 'published')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->unique()
                    ->all(),
            ],
            'dubai_location_id' => [
                'title'   => trans('Community'),
                'type'    => 'select',
                // 'choices' => DubaiLocations::orderBy('city')->pluck('city', 'id')->all(),
                'choices' => DubaiLocations::whereNotNull('community')
                    ->where('community', '!=', '')
                    ->orderBy('community')
                    ->pluck('community', 'id')
                    ->unique()
                    ->all(),
            ],
            'category_id' => [
                'title'   => trans('Category'),
                'type'    => 'select',
                // 'choices' => Category::orderBy('name')->pluck('name', 'id')->all(),
                'choices' => Category::where('status', 'published')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->unique()
                    ->all(),
            ],
            'agent_id' => [
                'title'   => trans('Agent'),
                'type'    => 'select',
                // 'choices' => Agent::orderBy('name')->pluck('name', 'id')->all(),
                'choices' => Agent::where('status', 'published')
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->unique()
                    ->all(),
            ],
            'price_from' => [
                'title' => trans('Price (Min)'),
                'type'  => 'number',
            ],
        ];
    }


    //   /**
    //  * Render custom filter fields.
    //  */
    // public function renderFilter(): string
    // {
    //     $html = parent::renderFilter();

    //     // Fetch data for dropdowns
    //     $investors = Investor::orderBy('name')->pluck('name', 'id')->all();
    //     $dubaiLocations = DubaiLocations::orderBy('city')->pluck('city', 'id')->all();
    //     $categories = Category::orderBy('name')->pluck('name', 'id')->all();
    //     $agents = Agent::orderBy('name')->pluck('name', 'id')->all();

    //     // Build new filter row
    //     $newRow = '<tr>
    //         <td class="border-0 pl-0 py-0" colspan="4">
    //             <div class="row">
    //                 <div class="col-3">
    //                     ' . $this->getFilterSelectDropdown(
    //                         'filter_investor_id',
    //                         trans('Investor'),
    //                         $investors
    //                     ) . '
    //                 </div>
    //                 <div class="col-3">
    //                     ' . $this->getFilterSelectDropdown(
    //                         'filter_dubai_location_id',
    //                         trans('Dubai Location'),
    //                         $dubaiLocations
    //                     ) . '
    //                 </div>
    //                 <div class="col-3">
    //                     ' . $this->getFilterSelectDropdown(
    //                         'filter_category_id',
    //                         trans('Category'),
    //                         $categories
    //                     ) . '
    //                 </div>
    //                 <div class="col-3">
    //                     ' . $this->getFilterSelectDropdown(
    //                         'filter_agent_id',
    //                         trans('Agent'),
    //                         $agents
    //                     ) . '
    //                 </div>
    //             </div>
    //             <div class="row mt-3">
    //                 <div class="col-3">
    //                     ' . $this->getFilterTextInput(
    //                         'filter_price',
    //                         trans('Price (Min)'),
    //                         'number'
    //                     ) . '
    //                 </div>
    //             </div>
    //         </td>
    //     </tr>';

    //     // Insert new row before closing </tbody>
    //     return str_replace('</tbody>', $newRow . '</tbody>', $html);
    // }





    //  /**
    //  * Helper: Generate dropdown filter.
    //  */
    // protected function getFilterSelectDropdown(string $name, string $label, array $options): string
    // {
    //     $select = '<select class="form-control" name="' . $name . '" id="' . $name . '">
    //         <option value="">' . trans('core/base::tables.select') . '</option>';
        
    //     foreach ($options as $value => $text) {
    //         $select .= '<option value="' . e($value) . '">' . e($text) . '</option>';
    //     }
        
    //     $select .= '</select>';
        
    //     return '
    //         <div class="form-group">
    //             <label class="control-label" for="' . $name . '">' . $label . '</label>
    //             ' . $select . '
    //         </div>';
    // }

    // /**
    //  * Helper: Generate text input filter.
    //  */
    // protected function getFilterTextInput(string $name, string $label, string $type = 'text'): string
    // {
    //     return '
    //         <div class="form-group">
    //             <label class="control-label" for="' . $name . '">' . $label . '</label>
    //             <input type="' . $type . '" class="form-control" id="' . $name . '" name="' . $name . '" value="">
    //         </div>';
    // }


}
