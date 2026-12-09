<?php

require_once 'usernotification.civix.php';

use CRM_Usernotification_ExtensionUtil as E;

function usernotification_civicrm_pageRun($page) {
  if (\Civi::settings()->get('usernotification_enabled')) {
    $title = \Civi::settings()->get('usernotification_title');
    if ($title) {
      $title = "<strong>$title</strong><br>";
    }

    $msg = \Civi::settings()->get('usernotification_message');

    CRM_Core_Region::instance('page-header')->add([
      'markup' => '<div class="help">' . $title . $msg . '</div>',
    ]);
  }
}

function usernotification_civicrm_config(&$config): void {
  _usernotification_civix_civicrm_config($config);
}

function usernotification_civicrm_install(): void {
  _usernotification_civix_civicrm_install();
}

function usernotification_civicrm_enable(): void {
  _usernotification_civix_civicrm_enable();
}
