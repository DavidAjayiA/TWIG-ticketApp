<?php
require_once __DIR__.'/../vendor/autoload.php';
use Symfony\Component\HttpFoundation\Request;
session_start();
$loader = new \Twig\Loader\FilesystemLoader(__DIR__.'/../templates');
$twig = new \Twig\Environment($loader);
$req = Request::createFromGlobals();
$route = $req->query->get('route','/');
if (!isset($_SESSION['users'])) $_SESSION['users'] = [];
if (!isset($_SESSION['tickets'])) $_SESSION['tickets'] = [];
function login_and_redirect($email, $target = '/?route=dashboard') {
  $_SESSION['ticketapp_session'] = bin2hex(random_bytes(12));
  $_SESSION['ticket_email'] = $email;
  echo "<!doctype html><html><head><meta charset='utf-8'></head><body>";
  echo "<script>localStorage.setItem('ticketapp_session', JSON.stringify({email: '".addslashes($email)."', token: '".$_SESSION['ticketapp_session']."'})); window.location='".$target."';</script>";
  echo "</body></html>";
  exit;
}
if ($route === '/') { echo $twig->render('landing.twig'); exit; }
if ($route === 'auth/login') {
  if ($req->getMethod() === 'POST') {
    $email = trim((string)$req->request->get('email',''));
    $password = trim((string)$req->request->get('password',''));
    if (!$email || !$password) { echo $twig->render('auth/login.twig', ['error'=>'Email and password are required']); exit; }
    $found = null;
    foreach ($_SESSION['users'] as $u) { if (strtolower($u['email'])===strtolower($email) && $u['password']===$password) { $found=$u; break; } }
    if (!$found) { echo $twig->render('auth/login.twig', ['error'=>'Invalid email or password']); exit; }
    login_and_redirect($email);
  }
  echo $twig->render('auth/login.twig'); exit;
}
if ($route === 'auth/signup') {
  if ($req->getMethod() === 'POST') {
    $email = trim((string)$req->request->get('email',''));
    $password = trim((string)$req->request->get('password',''));
    if (!$email || !$password) { echo $twig->render('auth/signup.twig', ['error'=>'Email and password are required']); exit; }
    if (strlen($password) < 6) { echo $twig->render('auth/signup.twig', ['error'=>'Password must be at least 6 characters']); exit; }
    foreach ($_SESSION['users'] as $u) { if (strtolower($u['email'])===strtolower($email)) { echo $twig->render('auth/signup.twig', ['error'=>'Email already registered']); exit; } }
    $_SESSION['users'][] = ['email'=>$email, 'password'=>$password];
    login_and_redirect($email);
  }
  echo $twig->render('auth/signup.twig'); exit;
}
if ($route === 'auth/logout') {
  unset($_SESSION['ticketapp_session']); unset($_SESSION['ticket_email']);
  echo "<!doctype html><html><head><meta charset='utf-8'></head><body><script>localStorage.removeItem('ticketapp_session'); window.location='/?route=/';</script></body></html>";
  exit;
}
if ($route === 'dashboard') {
  if (empty($_SESSION['ticketapp_session'])) { header('Location: /?route=auth/login'); exit; }
  echo $twig->render('dashboard.twig', ['tickets'=>$_SESSION['tickets']]); exit;
}
if ($route === 'tickets') {
  if (empty($_SESSION['ticketapp_session'])) { header('Location: /?route=auth/login'); exit; }
  echo $twig->render('tickets/list.twig', ['tickets'=>$_SESSION['tickets']]); exit;
}
if ($route === 'tickets/create') {
  if (empty($_SESSION['ticketapp_session'])) { header('Location: /?route=auth/login'); exit; }
  if ($req->getMethod() === 'POST') {
    $title = trim((string)$req->request->get('title',''));
    $status = (string)$req->request->get('status','');
    $description = trim((string)$req->request->get('description',''));
    if (!$title || !in_array($status,['open','in_progress','closed'])) {
      echo $twig->render('tickets/form.twig', ['error'=>'Validation error: title and valid status required']); exit;
    }
    $ticket = ['id'=>uniqid(), 'title'=>$title, 'status'=>$status, 'description'=>$description, 'createdAt'=>date('c')];
    array_unshift($_SESSION['tickets'], $ticket);
    header('Location: /?route=tickets'); exit;
  }
  echo $twig->render('tickets/form.twig'); exit;
}
if ($route === 'tickets/edit') {
  if (empty($_SESSION['ticketapp_session'])) { header('Location: /?route=auth/login'); exit; }
  $id = $req->query->get('id');
  $idx = null; foreach ($_SESSION['tickets'] as $i=>$t) if ($t['id']===$id) $idx=$i;
  if ($idx === null) { http_response_code(404); echo $twig->render('404.twig'); exit; }
  if ($req->getMethod() === 'POST') {
    $title = trim((string)$req->request->get('title',''));
    $status = (string)$req->request->get('status','');
    $desc = trim((string)$req->request->get('description',''));
    if (!$title || !in_array($status,['open','in_progress','closed'])) {
      echo $twig->render('tickets/form.twig', ['error'=>'Validation error: title and valid status required', 'ticket'=>$_SESSION['tickets'][$idx]]); exit;
    }
    $_SESSION['tickets'][$idx]['title'] = $title; $_SESSION['tickets'][$idx]['status'] = $status; $_SESSION['tickets'][$idx]['description'] = $desc;
    header('Location: /?route=tickets'); exit;
  }
  echo $twig->render('tickets/form.twig', ['ticket'=>$_SESSION['tickets'][$idx]]); exit;
}
if ($route === 'tickets/delete') {
  if (empty($_SESSION['ticketapp_session'])) { header('Location: /?route=auth/login'); exit; }
  $id = $req->query->get('id');
  $_SESSION['tickets'] = array_filter($_SESSION['tickets'], function($t) use($id){ return $t['id'] !== $id; });
  header('Location: /?route=tickets'); exit;
}
http_response_code(404); echo $twig->render('404.twig');
