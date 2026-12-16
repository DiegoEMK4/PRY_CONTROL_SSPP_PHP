<?php
class ConexionExterna{
	private $conect;

	public function __construct(){
		$connectionString = "mysql:host=".DB_HOST_EXT.";port=".DB_PORT_EXT.";dbname=".DB_NAME_EXT.";charset=".DB_CHARSET_EXT;
		try{
			$this->conect = new PDO($connectionString, DB_USER_EXT, DB_PASSWORD_EXT);
			$this->conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		}catch(PDOException $e){
			$this->conect = 'Error de conexión';
			echo "ERROR: " . $e->getMessage();
		}
	}

	public function conect(){
		return $this->conect;
	}
}
?>
