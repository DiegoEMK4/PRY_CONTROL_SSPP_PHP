<?php

class CL_DEPENDENCIA extends Mysql {
    
    //sección de atributos 
    private int $clave;
    private string $nombre;
    private string $direccion;
    private string $titular;

    //sección de métodos
    public function set_clave (int $x){
        $this->clave=$x;
    }

    public function get_clave ():int{
        return $this->clave;
    }

    public function set_nombre (string $x){
        $this->nombre=$x;
    }

    public function get_nombre ():string{
        return $this->nombre;
    }

    public function set_direccion (string $x){
        $this->direccion=$x;
    }

    public function get_direccion ():string{
        return $this->direccion;
    }

    public function set_titular (string $x){
        $this->titular=$x;
    }

    public function get_titular ():string{
        return $this->titular;
    }

    public function consultar_dep(): array {
        $sql = "SELECT clave, nombre, direccion, titular
                FROM DEPENDENCIA
                ORDER BY nombre ASC";
        return $this->select_all($sql);
    }

    public function busc_dep_esp( DateTime $fecha, int $clave_procs, string $matricula): array {
        $sql = "SELECT
                    d.clave,
                    d.nombre,
                    d.direccion,
                    d.titular,
                    p.nombre AS nombre_proceso,
                    ap.fecha AS fecha_proceso
                FROM ALUMNO_PROCESO AS ap
                INNER JOIN DEPENDENCIA AS d
                    ON d.clave = ap.DEPENDENCIA_clave
                INNER JOIN PROCESO AS p
                    ON p.clave = ap.PROCESO_clave
                WHERE ap.ALUMNO_matricula = ?
                  AND ap.PROCESO_clave = ?
                  AND ap.fecha = ?";

        $fila = $this->select(
            $sql,
            array(
                $matricula,
                $clave_procs,
                $fecha->format('Y-m-d')
            )
        );

        return !empty($fila) ? $fila : array();
    }
}
?>
