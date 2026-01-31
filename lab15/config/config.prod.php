<?php
return [
  'env' => 'prod',
  'debug' => false,

  // SỬA theo domain thật
  'base_url' => 'https://your-domain.com', // hoặc https://your-domain.com/LAB15

  'upload_dir' => __DIR__ . '/../public/uploads',
  'log_file'   => __DIR__ . '/../storage/logs/app.log',

  'db' => [
    'host' => 'localhost',
    'name' => 'cpanel_dbname',
    'user' => 'cpanel_dbuser',
    'pass' => 'cpanel_dbpass',
  ],
];
