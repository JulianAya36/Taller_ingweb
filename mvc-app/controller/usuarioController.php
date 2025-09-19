<?php
class UsuarioController {
  private $model;
  public function __construct(){ global $conexion; $this->model = new UsuarioModel($conexion); if(!isset($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16)); }
  private function requireAuth(){ if(!isset($_SESSION['usuario'])){ header('Location: /index.php?route=login'); exit; } }
  public function home(){ include __DIR__.'/../index.html'; }
  public function listar(){ $this->requireAuth(); $data = $this->model->listar(); include __DIR__.'/../view/lista.php'; }
  public function registrar(){ $this->requireAuth(); $t=$_POST['csrf']??''; if(!hash_equals($_SESSION['csrf'],$t)){echo 'CSRF'; return;} $n=trim($_POST['nombre']??''); $this->model->crear($n); header('Location: /index.php?route=listar'); }
  public function editar(){ $this->requireAuth(); if($_SERVER['REQUEST_METHOD']==='GET'){ $id=(int)($_GET['id']??0); $user=$this->model->obtener($id); include __DIR__.'/../view/formulario.php'; return;} $t=$_POST['csrf']??''; if(!hash_equals($_SESSION['csrf'],$t)){echo 'CSRF'; return;} $id=(int)($_POST['id']??0); $n=trim($_POST['nombre']??''); $this->model->actualizar($id,$n); header('Location:/index.php?route=listar'); }
  public function eliminar(){ $this->requireAuth(); $t=$_GET['csrf']??''; if(!hash_equals($_SESSION['csrf'],$t)){echo 'CSRF'; return;} $id=(int)($_GET['id']??0); $this->model->eliminar($id); header('Location:/index.php?route=listar'); }
  public function login(){ if($_SERVER['REQUEST_METHOD']==='GET'){ include __DIR__.'/../view/login.php'; return;} $u=trim($_POST['usuario']??''); $p=$_POST['password']??''; if($this->model->login($u,$p)){ $_SESSION['usuario']=$u; header('Location:/index.php?route=listar'); } else { $error='Inválido'; include __DIR__.'/../view/login.php'; } }
  public function logout(){ session_destroy(); header('Location:/index.php?route=login'); }
  public function token(){ header('Content-Type: application/json'); echo json_encode(['csrf'=>$_SESSION['csrf']]); }
}