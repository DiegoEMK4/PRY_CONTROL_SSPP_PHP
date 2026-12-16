<?php
require_once __DIR__ . '/CL_ALUMNO.php';

class CL_ALUMNO_PROCESO extends Mysql {

    //sección de atributos
    private DateTime $fecha;


    public function set_fecha(DateTime $x) {
        $this->fecha = $x;
    }

     public function get_fecha ():DateTime{
        return $this->fecha;
     }

    //sección de métodos
 
    public function verificar_registro(string $matricula): bool {
        $sql = "SELECT 1 FROM ALUMNO_PROCESO WHERE ALUMNO_matricula = ? LIMIT 1";
        $fila = $this->select($sql, array($matricula));
        return !empty($fila);
    }

    public function consultar_registro(string $matricula): array {
        $sql = "SELECT fecha, PROCESO_clave, ALUMNO_matricula,
                       DEPENDENCIA_clave
                FROM ALUMNO_PROCESO
                WHERE ALUMNO_matricula = ?
                ORDER BY fecha DESC
                LIMIT 1";

        $fila = $this->select($sql, array($matricula));

        return !empty($fila) ? $fila : array();
    }

  
    public function registrar_proceso(int $clave_procs, int $clave_dep, string $matricula){
    $sql = "INSERT INTO ALUMNO_PROCESO (
                fecha, PROCESO_clave, ALUMNO_matricula, DEPENDENCIA_clave
            )
            VALUES (?, ?, ?, ?)";

    $arrData = array(
        date('Y-m-d'),$clave_procs,$matricula,$clave_dep
    );
    
    try {

        $registrado = $this->insert($sql, $arrData);

        if ($registrado) {
            return 'registro_exitoso';
        }

        return 'registro_error';

    } catch (PDOException $e) {

        error_log(
            "registrar_proceso: error al registrar el proceso. "
            . $e->getMessage()
        );

        return 'registro_error';
    }
 }
}

?>
