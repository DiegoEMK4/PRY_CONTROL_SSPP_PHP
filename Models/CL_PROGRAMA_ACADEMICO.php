<?php
class CL_PROGRAMA_ACADEMICO extends Mysql {

    //sección de atributos
    private int $clave;
    private string $nombre;
   
    //sección de métodos
    public function set_clave (int $x){
        $this->clave= $x;
    }

    public function get_clave():int{
        return $this->clave;
    }
    
     public function set_nombre (string $x){
        $this->nombre=$x;
    }

    public function get_nombre ():string{
        return $this->nombre;
    }
}
?>
