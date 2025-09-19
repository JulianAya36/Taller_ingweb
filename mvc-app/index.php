<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/model/conexion.php';
require_once __DIR__.'/model/usuarioModel.php';
require_once __DIR__.'/controller/usuarioController.php';
$controller = new UsuarioController();
$route = $_GET['route'] ?? 'home';
switch ($route) {
  case 'home':       $controller->home(); break;
  case 'listar':     $controller->listar(); break;
  case 'registrar':  $controller->registrar(); break;
  case 'editar':     $controller->editar(); break;
  case 'eliminar':   $controller->eliminar(); break;
  case 'login':      $controller->login(); break;
  case 'logout':     $controller->logout(); break;
  case 'token':      $controller->token(); break;
  default: http_response_code(404); echo '404'; 
}