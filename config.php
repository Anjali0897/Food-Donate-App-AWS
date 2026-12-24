<?php
session_start();
function db(): PDO { static $p; return $p ??= new PDO('mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4', getenv('DB_USER'), getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); }
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES); }
function token(){ return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function check(){ if (!hash_equals(token(), (string)($_POST['t'] ?? ''))) { http_response_code(400); exit('The form expired. Go back and reload.'); } }
function val($k){ return mb_substr(trim((string)($_POST[$k] ?? '')),0,60); }
