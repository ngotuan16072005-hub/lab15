<?php
session_start();
require __DIR__ . '/../config/bootstrap.php';

$controller = $_GET['controller'] ?? 'product';
$action     = $_GET['action'] ?? 'index';

if ($controller !== 'product') die("Controller not found");

$c = new ProductController($pdo);
if (!method_exists($c, $action)) die("Action not found");
$c->$action();
