<?php

	class Mysql extends Conexion
	{
		private $conexion;

		function __construct()
		{
			$this->conexion = new Conexion();
			$this->conexion = $this->conexion->conect();
		}

		//Insertar un registro
		public function insert(string $query, array $arrValues)
		{
			$insert = $this->conexion->prepare($query);
			$resInsert = $insert->execute($arrValues);
			return $resInsert;
		}
		//Busca un registro (siempre con parámetros preparados)
		public function select(string $query, array $arrValues = array())
		{
			$result = $this->conexion->prepare($query);
			$result->execute($arrValues);
			$data = $result->fetch(PDO::FETCH_ASSOC);
			return $data;
		}
		//Devuelve todos los registros (siempre con parámetros preparados)
		public function select_all(string $query, array $arrValues = array())
		{
			$result = $this->conexion->prepare($query);
			$result->execute($arrValues);
			$data = $result->fetchall(PDO::FETCH_ASSOC);
			return $data;
		}
		//Actualiza registros
		public function update(string $query, array $arrValues)
		{
			$update = $this->conexion->prepare($query);
			$resExecute = $update->execute($arrValues);
			return $resExecute;
		}
		//Eliminar registros (siempre con parámetros preparados)
		public function delete(string $query, array $arrValues = array())
		{
			$result = $this->conexion->prepare($query);
			$del = $result->execute($arrValues);
			return $del;
		}
		//Devuelve el id autoincremental generado por el último insert
		public function lastInsertId()
		{
			return $this->conexion->lastInsertId();
		}
	}

?>
