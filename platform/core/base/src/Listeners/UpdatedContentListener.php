<?php

namespace Botble\Base\Listeners;

use Botble\Base\Events\UpdatedContentEvent;
use UserActivityLog;
use User;
use Exception;

class UpdatedContentListener
{

    /**
     * Handle the event.
     *
     * @param UpdatedContentEvent $event
     * @return void
     */
    public function handle(UpdatedContentEvent $event)
    {
        try {
            do_action(BASE_ACTION_AFTER_UPDATE_CONTENT, $event->screen, $event->request, $event->data);
          
                app(UserActivityLog::class)->createOrUpdate([
                    'action'         => 'your_property_updated_by_admin',
                    'reference_name' => $event->data->name,
                    'reference_url'  => route('public.vendor.properties.edit', $event->data->id),
                ]);
            
        } catch (Exception $exception) {
            info($exception->getMessage());
        }
    }
}
