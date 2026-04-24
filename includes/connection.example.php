<?php
// Copie este ficheiro para connection.php e preencha com as credenciais locais.
// connection.php está no .gitignore e não é enviado para o repositório.
ob_start();
session_start();

header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['HTTP_HOST'] == 'localhost' or $_SERVER['HTTP_HOST'] == '192.168.1.29') {
    DEFINE('DB_USER', 'seu_utilizador');
    DEFINE('DB_PASSWORD', 'sua_senha');
    DEFINE('DB_HOST', 'localhost');
    DEFINE('DB_NAME', 'seu_base_de_dados');
} else {
    DEFINE('DB_USER', 'seu_utilizador');
    DEFINE('DB_PASSWORD', 'sua_senha');
    DEFINE('DB_HOST', 'localhost');
    DEFINE('DB_NAME', 'seu_base_de_dados');
}

$mysqli = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

if ($mysqli->connect_errno) {
    echo 'Failed to connect to MySQL: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error;
}

$mysqli->set_charset('utf8mb4');
mysqli_query($mysqli, 'SET NAMES utf8mb4');
mysqli_query($mysqli, 'SET CHARACTER SET utf8mb4');

mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

$site_url = 'http://localhost/latest_flutter_ebook/';

$site_status = 'live';
if ($site_status == 'demo') {
    define('PURCHASE', 'disabled');
} else {
    define('PURCHASE', '');
}

$setting_qry = "SELECT * FROM tbl_settings where id='1'";
$setting_result = mysqli_query($mysqli, $setting_qry);
$settings_details = mysqli_fetch_assoc($setting_result);

define('APP_NAME', $settings_details['app_name']);
define('APP_LOGO', $settings_details['app_logo']);
define('API_LATEST_LIMIT', $settings_details['api_latest_limit']);
define('API_CAT_ORDER_BY', $settings_details['api_cat_order_by']);
define('API_CAT_POST_ORDER_BY', $settings_details['api_cat_post_order_by']);
define('API_AUTHOR_ORDER_BY', $settings_details['api_author_order_by']);
define('API_AUTHOR_POST_ORDER_BY', $settings_details['api_author_post_order_by']);

if (isset($_SESSION['id'])) {
    $profile_qry = "SELECT * FROM tbl_admin where id='" . $_SESSION['id'] . "'";
    $profile_result = mysqli_query($mysqli, $profile_qry);
    $profile_details = mysqli_fetch_assoc($profile_result);

    define('PROFILE_IMG', $profile_details['image']);
    define('USERNAME', $profile_details['username']);
}
?>
