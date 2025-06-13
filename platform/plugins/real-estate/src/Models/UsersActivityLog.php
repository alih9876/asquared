<?php

namespace Botble\RealEstate\Models;


use Html;
use Botble\Base\Models\BaseModel;
// use Illuminate\Database\Eloquent\Model;


class UsersActivityLog extends BaseModel
{
    /**
     * @var string
     */
    protected $table = 'user_activity_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'action',
        'user_agent',
        'reference_url',
        'reference_name',
        'ip_address',
        'user_id',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->user_agent = $model->user_agent ? $model->user_agent : request()->userAgent();
            $model->ip_address = $model->ip_address ? $model->ip_address : request()->ip();
            // Auto-assign user_id if not set and authenticated user is available
            if (!$model->user_id && auth()->check()) {
                $model->user_id = auth()->id();
            }
            $model->reference_url = str_replace(url('/'), '', $model->reference_url);
        });
    }

    /**
     * @return array|\Illuminate\Contracts\Translation\Translator|string|null
     */
    public function getDescription()
    {
        $name = $this->reference_name;
        if ($this->reference_name && $this->reference_url) {
            $name = Html::link($this->reference_url, $this->reference_name, ['style' => 'color: #1d9977']);
        }

        $time = Html::tag('span', $this->created_at->diffForHumans(), ['class' => 'small italic']);

        return trans('plugins/vendor::dashboard.actions.' . $this->action, ['name' => $name]) . ' . ' . $time;
    }
}
