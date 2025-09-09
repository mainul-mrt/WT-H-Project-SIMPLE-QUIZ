<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('MVC_APP_PATH', BASE_PATH . '/app');

// POINT THIS to the folder that contains your legacy files (admin/, faculty/, student/, index.php, etc.)
define('LEGACY_ROOT', realpath(__DIR__ . '/../../')); // e.g. C:/xampp/htdocs/WEB_PROJECT

date_default_timezone_set('Asia/Dhaka');

require MVC_APP_PATH . '/Core/Autoloader.php';

$routes = require MVC_APP_PATH . '/routes.php';

$app = new App\Core\App($routes);
$app->run();
