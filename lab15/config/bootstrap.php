<?php
// chọn config: có local thì dùng local, không thì prod
$configFile = __DIR__ . '/config.prod.php';
if (file_exists(__DIR__ . '/config.local.php')) {
  $configFile = __DIR__ . '/config.local.php';
}
$config = require $configFile;

// log + error
ini_set('log_errors', '1');
ini_set('error_log', $config['log_file']);

if ($config['debug']) {
  ini_set('display_errors', '1');
  error_reporting(E_ALL);
} else {
  ini_set('display_errors', '0');
  error_reporting(E_ALL);
}

// load
require __DIR__ . '/../helpers.php';
require __DIR__ . '/../app/models/ProductModel.php';
require __DIR__ . '/../app/controllers/ProductController.php';

// PDO
$dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], $options);

// const
define('BASE_URL', rtrim($config['base_url'], '/'));
define('UPLOAD_DIR', rtrim($config['upload_dir'], '/\\'));
define('UPLOAD_URL', BASE_URL . '/uploads');
