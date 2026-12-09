<?php

use CRM_Usernotification_ExtensionUtil as E;

return [
  'usernotification_enabled' => [
    'name' => 'usernotification_enabled',
    'title' => E::ts('Enabled?'),
    'required' => true,
    'type' => 'Boolean',
    'html_type' => 'YesNo',
    'quick_form_type' => 'YesNo',
    'is_domain' => 1,
    'is_contact' => 0,
    'settings_pages' => ['usernotification' => ['weight' => 10]],
  ],
  'usernotification_title' => [
    'name' => 'usernotification_title',
    'title' => E::ts('Title'),
    'required' => true,
    'default' => '⚠️ Attention',
    'type' => 'String',
    'html_type' => 'text',
    'html_attributes' => [
      'class' => 'huge',
    ],
    'is_domain' => 1,
    'is_contact' => 0,
    'settings_pages' => ['usernotification' => ['weight' => 20]],
  ],
  'usernotification_message' => [
    'name' => 'usernotification_message',
    'title' => E::ts('Message'),
    'required' => true,
    'default' => 'Your IT administrator will give free drinks 🥂 🍷 to all users at 17h00.',
    'type' => 'String',
    'html_type' => 'textarea',
    'is_domain' => 1,
    'is_contact' => 0,
    'settings_pages' => ['usernotification' => ['weight' => 30]],
  ],
];
