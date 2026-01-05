<?php

namespace App\Controllers;

class Updates extends Security_Controller {

    function __construct() {
        parent::__construct();
        $this->access_only_admin_or_settings_admin();
    }

    function index() {
        $view_data['supported_until'] = null;
        $view_data['has_support'] = true; // Локальная установка всегда имеет "поддержку"
        $view_data['license_error'] = "";
        $view_data['installable_updates'] = array();
        $view_data['downloadable_updates'] = array();
        $view_data['current_version'] = get_setting("app_version");
        $view_data['installation_disabled'] = false; // Локальная установка всегда разрешена

        return $this->template->rander("updates/index", $view_data);
    }

    function download_updates($version = "") {
        // В локальной версии загрузка обновлений недоступна
        echo json_encode(array("success" => false, 'message' => "Updates are not available for local installation."));
    }

    function do_update($version = "", $file_hash = "", $acknowledged = 0) {
        // В локальной версии обновления недоступны
        echo json_encode(array("success" => false, 'message' => "Updates are not available for local installation."));
    }

    function systeminfo() {
        phpinfo();
    }

    function verify() {
        // В локальной версии верификация не требуется
        $this->Settings_model->save_setting("app_verification_key", "local_installation_" . substr(md5(rand()), 0, 15));
        $this->Settings_model->save_setting("disable_installation", "");
        
        app_redirect("Updates");
    }

    function disable_installation() {
        // В локальной версии отключение установки не требуется
        echo json_encode(array("success" => false, 'message' => "This feature is not available for local installation."));
    }

    function enable_installation() {
        // В локальной версии всегда включена
        $this->Settings_model->save_setting("disable_installation", "0");
        echo json_encode(array("success" => true));
    }
}

/* End of file Updates.php */
/* Location: ./app/controllers/Updates.php */