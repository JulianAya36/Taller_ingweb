<?php
class UsuarioModel {
  private $db;
  public function __construct($conexion){ $this->db=$conexion; }
  public function crear(string $nombre): bool {
    $stmt = mysqli_prepare($this->db, "INSERT INTO usuarios (nombre) VALUES (?)");
    mysqli_stmt_bind_param($stmt, 's', $nombre);
    return mysqli_stmt_execute($stmt);
  }
  public function listar(): array {
    $res = mysqli_query($this->db, "SELECT id, nombre FROM usuarios ORDER BY id DESC");
    return $res? mysqli_fetch_all($res, MYSQLI_ASSOC):[];
  }
  public function obtener(int $id): ?array {
    $stmt = mysqli_prepare($this->db, "SELECT id, nombre FROM usuarios WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $r = mysqli_stmt_get_result($stmt);
    $row = $r? mysqli_fetch_assoc($r):null;
    return $row?:null;
  }
  public function actualizar(int $id, string $nombre): bool {
    $stmt = mysqli_prepare($this->db, "UPDATE usuarios SET nombre=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
    return mysqli_stmt_execute($stmt);
  }
  public function eliminar(int $id): bool {
    $stmt = mysqli_prepare($this->db, "DELETE FROM usuarios WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    return mysqli_stmt_execute($stmt);
  }
  public function login(string $usuario, string $password): bool {
    $hash = password_hash('demo', PASSWORD_DEFAULT); // placeholder para demo
    return $usuario==='admin' && password_verify($password, $hash);
  }
}