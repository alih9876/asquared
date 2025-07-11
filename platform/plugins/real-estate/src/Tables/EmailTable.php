<?php

namespace Botble\RealEstate\Tables;

use Botble\Table\Abstracts\TableAbstract;
use Illuminate\Contracts\Routing\UrlGenerator;
use Yajra\DataTables\DataTables;

class EmailTable extends TableAbstract
{
    protected $emailData = [];
    protected $hasActions = true;
    protected $hasFilter = true;

    public function __construct(DataTables $table, UrlGenerator $urlGenerator)
    {
        parent::__construct($table, $urlGenerator);
        $this->setOption('id', 'hostinger-email-table');
    }

    // Set data fetched from API
    public function setEmailData(array $data)
    {
        $this->emailData = $data;
    }

    public function ajax()
    {
        return $this->table
            ->of($this->emailData)
            ->editColumn('mailbox', function ($item) {
                return $item['mailbox'] . '@' . $item['domain'];
            })
            ->editColumn('disk_usage', function ($item) {
                return $item['disk_usage'] . ' MB';
            })
            ->editColumn('disk_limit', function ($item) {
                return $item['disk_limit'] . ' MB';
            })
            ->editColumn('is_active', function ($item) {
                return $item['is_active'] 
                    ? '<span class="badge bg-success">Active</span>' 
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('operations', function ($item) {
                $edit = '<a href="#" class="btn btn-sm btn-icon btn-primary" 
                         data-bs-toggle="modal" data-bs-target="#edit-email-modal"
                         data-id="' . $item['id'] . '" data-mailbox="' . $item['mailbox'] . '"
                         data-domain="' . $item['domain'] . '"><i class="fa fa-edit"></i></a>';

                $delete = '<a href="#" class="btn btn-sm btn-icon btn-danger delete-email" 
                            data-id="' . $item['id'] . '"><i class="fa fa-trash"></i></a>';

                return $edit . ' ' . $delete;
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function columns()
    {
        return [
            'id' => [
                'title' => 'ID',
                'width' => '20px',
            ],
            'mailbox' => [
                'title' => trans('plugins/real-estate::email.email_address'),
                'class' => 'text-left',
            ],
            'disk_usage' => [
                'title' => trans('plugins/real-estate::email.disk_used'),
            ],
            'disk_limit' => [
                'title' => trans('plugins/real-estate::email.disk_limit'),
            ],
            'is_active' => [
                'title' => trans('core/base::tables.status'),
                'width' => '100px',
            ],
            'operations' => [
                'title' => trans('core/base::tables.operations'),
                'width' => '100px',
            ],
        ];
    }

    public function buttons()
    {
        return [
            'create' => [
                'link' => '#',
                'text' => '<i class="fa fa-plus"></i> ' . trans('plugins/real-estate::email.create'),
                'class' => 'btn btn-primary create-email-btn',
                'data-bs-toggle' => 'modal',
                'data-bs-target' => '#create-email-modal',
            ],
        ];
    }

    public function getBulkChanges(): array
    {
        return [
            'mailbox' => [
                'title' => trans('plugins/real-estate::email.email_address'),
            ],
            'is_active' => [
                'title' => trans('core/base::tables.status'),
                'type' => 'select',
                'choices' => [
                    true => 'Active',
                    false => 'Inactive'
                ],
            ],
        ];
    }
}