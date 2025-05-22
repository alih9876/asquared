<?php

namespace Botble\RealEstate\Tables;

use Botble\RealEstate\Enums\ProjectStatusEnum;
// use Botble\RealEstate\Models\Project;
use Botble\RealEstate\Models\DubaiLocations;
use Botble\RealEstate\Repositories\Interfaces\DubaiLocationInterface;
use Botble\Table\Abstracts\TableAbstract;
use Html;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Throwable;
use Yajra\DataTables\DataTables;

class DubaiLocationTable extends TableAbstract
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
     * @param DubaiLocationInterface $dubaiLocationRepository
     */
    public function __construct(DataTables $table, UrlGenerator $urlGenerator, DubaiLocationInterface $dubaiLocationRepository)
    {
        $this->repository = $dubaiLocationRepository;
        // $this->setOption('id', 'table-plugins-real-estate-projects');
        $this->setOption('id', 'table-plugins-real-estate-dubai-locations');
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
            // ->editColumn('location', function ($item) {
            //     return anchor_link(route('dubai_location.edit', $item->id), $item->location);
            // })
            ->editColumn('banner_image', function ($item) {
                return Html::image(get_object_image($item->banner_image, 'thumb'), $item->location, ['width' => 50]);
            })
            ->editColumn('checkbox', function ($item) {
                return table_checkbox($item->id);
            })
            ->editColumn('city', function ($item) {
                return anchor_link(route('dubai_location.edit', $item->id), $item->city);
                // return $item->city;
            })
            ->editColumn('community', function ($item) {
                return $item->community;
            })
            ->editColumn('subcommunity', function ($item) {
                return $item->subcommunity;
            })
            ->editColumn('property', function ($item) {
                return $item->property;
            })
            ->editColumn('lat', function ($item) {
                return $item->lat;
            })
            ->editColumn('long', function ($item) {
                return $item->long;
            });

        return apply_filters(BASE_FILTER_GET_LIST_DATA, $data, $this->repository->getModel())
            ->addColumn('operations', function ($item) {
                return table_actions('dubai_location.edit', 'dubai_location.destroy', $item);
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
            're_dubai_locations.id',
            're_dubai_locations.banner_image',
            // 're_dubai_locations.location',
            're_dubai_locations.city',
            're_dubai_locations.community',
            're_dubai_locations.subcommunity',
            're_dubai_locations.property',
            're_dubai_locations.lat',
            're_dubai_locations.long',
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
                'name'  => 're_dubai_locations.id',
                'title' => trans('core/base::tables.id'),
                'width' => '20px',
            ],
            'banner_image'  => [
                'name'  => 're_dubai_locations.banner_image',
                'title' => trans('core/base::tables.image'),
                'width' => '60px',
            ],
            // 'location'   => [
            //     'name'  => 're_dubai_locations.location',
            //     'title' => trans('Location'),
            //     'class' => 'text-left',
            // ],
            'city'   => [
                'name'  => 're_dubai_locations.city',
                'title' => trans('City'),
                'class' => 'text-left',
            ],
            'community'   => [
                'name'  => 're_dubai_locations.community',
                'title' => trans('Community'),
                'class' => 'text-left',
            ],
            'subcommunity'   => [
                'name'  => 're_dubai_locations.subcommunity',
                'title' => trans('Sub Community'),
                'class' => 'text-left',
            ],
            'property'   => [
                'name'  => 're_dubai_locations.property',
                'title' => trans('Property'),
                'class' => 'text-left',
            ],
            'lat'   => [
                'name'  => 're_dubai_locations.lat',
                'title' => trans('Latitude'),
                'class' => 'text-left',
            ],
            'long'   => [
                'name'  => 're_dubai_locations.long',
                'title' => trans('Longitude'),
                'class' => 'text-left',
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
        $buttons = $this->addCreateButton(route('dubai_location.create'), 'dubai_location.create');

        return apply_filters(BASE_FILTER_TABLE_BUTTONS, $buttons, DubaiLocations::class);
    }

    /**
     * @return array
     * @throws Throwable
     */
    public function bulkActions(): array
    {
        return $this->addDeleteAction(route('dubai_location.deletes'), 'dubai_location.destroy', parent::bulkActions());
    }

    /**
     * @return mixed
     */
    public function getBulkChanges(): array
    {
        return [
            're_dubai_locations.city'   => [
                'title'    => trans('City'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
            're_dubai_locations.community'   => [
                'title'    => trans('Community'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
             're_dubai_locations.subcommunity'   => [
                'title'    => trans('SubCommunity'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
             're_dubai_locations.property'   => [
                'title'    => trans('Property'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
             're_dubai_locations.lat'   => [
                'title'    => trans('Latitude'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
             're_dubai_locations.long'   => [
                'title'    => trans('Longitude'),
                'type'     => 'text',
                'validate' => 'required|max:120',
            ],
        ];
    }
}
