<?php 

class Usuario {

	private $tabla = 'usuarios';
	private $conexion;

	public function __construct() {
		
	}

	/* Método para obtener la conexión */
	public function obtenerConexion(){
		$dbObj = new Db();
		$this->conexion = $dbObj->conection;
	}

	/* Registrar nuevo usuario */
	public function registrar($datos){
		$this->obtenerConexion();

		// Validar que el correo no exista
		if($this->existeCorreo($datos['correo'])){
			return ['exito' => false, 'mensaje' => 'El correo ya está registrado'];
		}

		// Hashear la contraseña
		$contrasenaHash = password_hash($datos['contrasena'], PASSWORD_DEFAULT);

		$sql = "INSERT INTO ".$this->tabla." (nombre, correo, contrasena, telefono, rol) VALUES (?, ?, ?, ?, ?)";
		$stmt = $this->conexion->prepare($sql);
		$rol = isset($datos['rol']) ? $datos['rol'] : 'usuario';
		
		try {
			$stmt->execute([
				$datos['nombre'], 
				$datos['correo'], 
				$contrasenaHash, 
				$datos['telefono'], 
				$rol
			]);
			return ['exito' => true, 'mensaje' => 'Usuario registrado exitosamente', 'id' => $this->conexion->lastInsertId()];
		} catch (Exception $e) {
			return ['exito' => false, 'mensaje' => 'Error al registrar usuario: ' . $e->getMessage()];
		}
	}

	/* Iniciar sesión */
	public function iniciarSesion($correo, $contrasena){
		$this->obtenerConexion();

		$sql = "SELECT * FROM ".$this->tabla." WHERE correo = ? AND activo = 1";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$correo]);
		$usuario = $stmt->fetch();

		if($usuario && password_verify($contrasena, $usuario['contrasena'])){
			// Actualizar último acceso
			$this->actualizarUltimoAcceso($usuario['id']);
			
			// Remover la contraseña del array antes de devolverlo
			unset($usuario['contrasena']);
			
			return ['exito' => true, 'usuario' => $usuario];
		}

		return ['exito' => false, 'mensaje' => 'Correo o contraseña incorrectos'];
	}

	/* Verificar si existe un correo */
	public function existeCorreo($correo){
		$this->obtenerConexion();
		$sql = "SELECT id FROM ".$this->tabla." WHERE correo = ?";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$correo]);
		return $stmt->fetch() ? true : false;
	}

	/* Obtener todos los usuarios */
	public function obtenerUsuarios(){
		$this->obtenerConexion();
		$sql = "SELECT id, nombre, correo, telefono, direccion, rol, fecha_registro, ultimo_acceso, activo FROM ".$this->tabla." ORDER BY fecha_registro DESC";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll();
	}

	/* Obtener usuario por ID */
	public function obtenerUsuarioPorId($id){
		if(is_null($id)) return false;
		$this->obtenerConexion();
		$sql = "SELECT id, nombre, correo, telefono, direccion, rol, fecha_registro, ultimo_acceso, activo FROM ".$this->tabla." WHERE id = ?";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$id]);
		return $stmt->fetch();
	}

	/* Actualizar usuario */
	public function actualizar($datos){
		$this->obtenerConexion();

		// Verificar que el usuario existe
		$usuarioActual = $this->obtenerUsuarioPorId($datos['id']);
		if(!$usuarioActual){
			return ['exito' => false, 'mensaje' => 'Usuario no encontrado'];
		}

		// Verificar si el correo ya existe en otro usuario
		$sql = "SELECT id FROM ".$this->tabla." WHERE correo = ? AND id != ?";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$datos['correo'], $datos['id']]);
		if($stmt->fetch()){
			return ['exito' => false, 'mensaje' => 'El correo ya está en uso por otro usuario'];
		}

		// Actualizar datos
		$sql = "UPDATE ".$this->tabla." SET nombre=?, correo=?, telefono=?, direccion=?, rol=?, activo=? WHERE id=?";
		$stmt = $this->conexion->prepare($sql);
		
		try {
			$stmt->execute([
				$datos['nombre'],
				$datos['correo'],
				$datos['telefono'],
				$datos['direccion'] ?? null,
				$datos['rol'],
				isset($datos['activo']) ? 1 : 0,
				$datos['id']
			]);
			return ['exito' => true, 'mensaje' => 'Usuario actualizado correctamente'];
		} catch (Exception $e) {
			return ['exito' => false, 'mensaje' => 'Error al actualizar: ' . $e->getMessage()];
		}
	}

	/* Cambiar contraseña */
	public function cambiarContrasena($id, $contrasenaAntigua, $contrasenaNueva){
		$this->obtenerConexion();

		// Verificar contraseña antigua
		$sql = "SELECT contrasena FROM ".$this->tabla." WHERE id = ?";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$id]);
		$usuario = $stmt->fetch();

		if(!$usuario || !password_verify($contrasenaAntigua, $usuario['contrasena'])){
			return ['exito' => false, 'mensaje' => 'La contraseña actual es incorrecta'];
		}

		// Actualizar contraseña
		$contrasenaHash = password_hash($contrasenaNueva, PASSWORD_DEFAULT);
		$sql = "UPDATE ".$this->tabla." SET contrasena=? WHERE id=?";
		$stmt = $this->conexion->prepare($sql);
		
		try {
			$stmt->execute([$contrasenaHash, $id]);
			return ['exito' => true, 'mensaje' => 'Contraseña actualizada correctamente'];
		} catch (Exception $e) {
			return ['exito' => false, 'mensaje' => 'Error al cambiar contraseña'];
		}
	}

	/* Eliminar usuario */
	public function eliminar($id){
		$this->obtenerConexion();
		
		// No permitir eliminar al admin principal
		if($id == 1){
			return ['exito' => false, 'mensaje' => 'No se puede eliminar el usuario administrador principal'];
		}

		$sql = "DELETE FROM ".$this->tabla." WHERE id = ?";
		$stmt = $this->conexion->prepare($sql);
		
		try {
			$stmt->execute([$id]);
			return ['exito' => true, 'mensaje' => 'Usuario eliminado correctamente'];
		} catch (Exception $e) {
			return ['exito' => false, 'mensaje' => 'Error al eliminar usuario'];
		}
	}

	/* Actualizar último acceso */
	private function actualizarUltimoAcceso($id){
		$sql = "UPDATE ".$this->tabla." SET ultimo_acceso = NOW() WHERE id = ?";
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$id]);
	}

	/* Obtener estadísticas del usuario */
	public function obtenerEstadisticas($id){
		$this->obtenerConexion();
		
		$sql = "SELECT 
					COUNT(v.id) as total_compras,
					COALESCE(SUM(v.total), 0) as total_gastado,
					MAX(v.fecha_venta) as ultima_compra
				FROM usuarios u
				LEFT JOIN ventas v ON u.id = v.usuario_id AND v.estado = 'completada'
				WHERE u.id = ?
				GROUP BY u.id";
		
		$stmt = $this->conexion->prepare($sql);
		$stmt->execute([$id]);
		return $stmt->fetch();
	}

}

?>