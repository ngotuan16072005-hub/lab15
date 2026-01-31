<?php
function setFlash(string $key, string $msg): void {
  $_SESSION['flash'][$key] = $msg;
}
function getFlash(string $key): ?string {
  if (!isset($_SESSION['flash'][$key])) return null;
  $msg = $_SESSION['flash'][$key];
  unset($_SESSION['flash'][$key]);
  return $msg;
}

// log app (ghi vào storage/logs/app.log)
function appLog(string $msg): void {
  $line = date('[Y-m-d H:i:s] ') . $msg . PHP_EOL;
  error_log($line, 3, __DIR__ . '/storage/logs/app.log');
}
