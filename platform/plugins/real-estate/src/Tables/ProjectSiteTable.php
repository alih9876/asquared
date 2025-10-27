<?php

namespace Botble\RealEstate\Tables;

use Botble\RealEstate\Enums\ProjectStatusEnum;
// use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Models\ProjectSite;
// use Botble\RealEstate\Repositories\Interfaces\DubaiLocationInterface;
use Botble\RealEstate\Repositories\Interfaces\ProjectSiteInterface;
use Botble\Table\Abstracts\TableAbstract;
use Html;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Throwable;
use Yajra\DataTables\DataTables;

class ProjectSiteTable extends TableAbstract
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
     * @param ProjectSiteInterface $dubaiLocationRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlGenerator, ProjectSiteInterface $projectSiteRepository)
    {
        $this->repository = $projectSiteRepository;
        // $this->setOption('id', 'table-plugins-real-estate-projects');
        $this->setOption('id', 'table-plugins-real-estate-project-site-locations');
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
            ->editColumn('site_type', function ($item) {
                // 0 => Project, 1 => Community
                return ((int)$item->site_type === 0) ? 'Project' : 'Community';
            })
            ->editColumn('project_id', function ($item) {
                if($item->project){
                    $itemProject = $item->project;
                    $itemProjectName = $itemProject->name;
                }
                else{
                    $itemProjectName = null;
                }
                return $itemProjectName;
            })
            ->editColumn('project_id', function ($item) {
             
                // If site_type == 0 show project name, if site_type == 1 show dubai location community
                if ((int)$item->site_type === 0) {
                    if($item->project){
                        $itemProject = $item->project;
                        $itemProjectName = $itemProject->name;
                    }
                    else{
                        $itemProjectName = null;
                    }
                    return $itemProjectName;
                }
               
                // For community (site_type == 1) try multiple possible relation/property names
                if($item->dubaiLocation){
                  
                    $itemDubaiLocation = $item->dubaiLocation;
                    $community = $itemDubaiLocation->community;
                }
                else{
                    $community = null;
                }
                return $community;
            })
            ->editColumn('template_id', function ($item) {
                return anchor_link(route('project_site.edit', $item->id), $item->template->name);
                // return $item->city;
            })
          
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })

            ->editColumn('site_url', function ($item) {
                return $item->site_url;
            });
         

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('project_site.edit', 'project_site.destroy', $item);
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
            're_project_sites.id',
            're_project_sites.site_type',
            're_project_sites.project_id',
            're_project_sites.template_id',
            're_project_sites.site_url',
             're_project_sites.dubai_location_id',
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
            'id'     => [
                'name'  => 're_project_sites.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'site_type' => [
                'name'  => 're_project_sites.site_type',
                'title' => 'Site Type',
                'width' => '80px',
            ],
            'project_id'  => [
                'name'  => 're_project_sites.project_id',
                'title' => 'Title',
                'width' => '60px',
            ],
            'template_id'  => [
                'name'  => 're_project_sites.template_id',
                'title' => 'Template',
                'width' => '60px',
            ],
            'site_url'  => [
                'name'  => 're_project_sites.site_url',
                'title' => 'Site URL',
                'width' => '60px',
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
        $buttons = $this->addCreateButton(route('project_site.create'), 'project_site.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, ProjectSite::class);
    }

    /**
     * @return array
     * @throws Throwable
     */
    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('project_site.deletes'), 'project_site.destroy', parent::bulkActions());
    }

    /**
     * @return mixed
     */
    public function getBulkChanges(): array
    {
        return [
            're_project_sites.site_url'   => [
                'title'    => trans('Site URL'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
        
        ];
    }
}
