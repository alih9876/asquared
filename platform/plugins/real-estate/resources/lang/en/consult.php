<?php

use Botble\RealEstate\Enums\ConsultStatusEnum;

return [
    'name'                          => 'Leads',
    'edit'                          => 'View lead',
    'statuses'                      => [
        ConsultStatusEnum::READ   => 'Read',
        ConsultStatusEnum::UNREAD => 'UnRead',
    ],
    'phone'                         => 'Phone',
    'settings'                      => [
        'email' => [
            'title'       => 'Lead',
            'description' => 'Lead email configuration',
            'templates'   => [
                'notice_title'       => 'Send notice to administrator',
                'notice_description' => 'Email template to send notice to administrator when system get new Lead',
            ],
        ],
    ],
    'content'                       => 'Details',
    'Lead_information'           => 'Lead information',
    'email'                         => [
        'header'  => 'Email',
        'title'   => 'New Lead from your site',
        'success' => 'Thank you for interest. One of our sales representatives will be in touch with you shortly.',
        'failed'  => 'Can\'t send request on this time, please try again later!',
    ],
    'name.required'                 => 'Name is required',
    'email.required'                => 'Email is required',
    'email.email'                   => 'The email address is not valid',
    'content.required'              => 'Content is required',
    'g-recaptcha-response.required' => 'Please confirm you are not a robot before sending the message.',
    'g-recaptcha-response.captcha'  => 'You are not confirm robot yet.',
    'Lead_sent_from'             => 'This Lead information sent from',
    'time'                          => 'Time',
    'Lead_id'                    => 'Lead ID',
    'form_name'                     => 'Name',
    'form_email'                    => 'Email',
    'form_phone'                    => 'Phone',
    'mark_as_read'                  => 'Mark as read',
    'mark_as_unread'                => 'Mark as unread',
    'new_lead_notice'            => 'You have <span class="bold">:count</span> New Leads',
    'view_all'                      => 'View all',
    'project'                       => 'Project',
    'property'                      => 'Property',
];
