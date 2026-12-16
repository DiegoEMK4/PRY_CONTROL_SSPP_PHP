<?php

	class MysqlExterna extends ConexionExterna
	{
		private $conexion;

		function __construct()
		{
			$this->conexion = new ConexionExterna();
			$this->conexion = $this->conexion->conect();
		}

		//Busca un registro
		public function select(string $query, array $arrValues = array())
		{
			$result = $this->conexion->prepare($query);
			$result->execute($arrValues);
			$data = $result->fetch(PDO::FETCH_ASSOC);
			return $data;
		}
		//Devuelve todos los registros
		public function select_all(string $query, array $arrValues = array())
		{
			$result = $this->conexion->prepare($query);
			$result->execute($arrValues);
			$data = $result->fetchall(PDO::FETCH_ASSOC);
			return $data;
		}
	}

?>
