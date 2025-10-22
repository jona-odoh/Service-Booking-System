<?php
require_once __DIR__ . '/config.php';

function csrf_token(){ if (empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function csrf_field(){ echo '<input type="hidden" name="_csrf" value="'.htmlspecialchars(csrf_token(),ENT_QUOTES).'">'; }
function verify_csrf(){ if (!isset($_POST['_csrf']) || !hash_equals($_SESSION['_csrf']??'', $_POST['_csrf'])) die('Invalid CSRF'); }

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function set_flash($k,$v){ $_SESSION['_flash'][$k]=$v; }
function get_flash($k){ if(isset($_SESSION['_flash'][$k])){ $v=$_SESSION['_flash'][$k]; unset($_SESSION['_flash'][$k]); return $v;} return null; }

function is_logged_in(){ return !empty($_SESSION['user']); }
function current_user(){ return $_SESSION['user'] ?? null; }
function is_admin(){ return (current_user()['role'] ?? '')==='admin'; }
function require_login(){ if(!is_logged_in()){ header('Location: '.APP_URL.'/login.php'); exit; } }
function require_admin(){ if(!is_admin()){ header('Location: '.APP_URL.'/index.php'); exit; } }
?>
