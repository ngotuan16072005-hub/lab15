<?php
return [
  'env' => 'local',
  'debug' => true,

  // SỬA lại cho đúng đường dẫn bạn chạy local
  // Nếu bạn mở: http://localhost/LAB15/public/
  'base_url' => 'http://localhost/LAB15/public',

  'upload_dir' => __DIR__ . '/../public/uploads',
  'log_file'   => __DIR__ . '/../storage/logs/app.log',

  'db' => [
    'host' => 'localhost',
    'name' => 'lab15',     // sửa đúng DB của bạn
    'user' => 'root',
    'pass' => '',
  ],
];
