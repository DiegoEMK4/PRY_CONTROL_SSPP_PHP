<?php

class CL_ALUMNO extends MysqlExterna {
    // SECCION DE ATRIBUTOS
    private string $matricula;

    // SECCION DE METODOS
    public function set_matricula(string $x) {
        $this->matricula = $x;
    }

     public function get_matricula ():string{
        return $this->matricula;
     }

    
    public function consultar_matr(): array {
        $sql = "SELECT matricula, nombre, primer_apellido, segundo_apellido,
                       periodo, promedio, licenciatura, entidad, colonia_localidad,
                       direccion_calle, municipio, cp, telefono_padre_tutor,
                       telefono_celular, correo_institucional, clave_dep
                FROM alumno
                WHERE matricula = ?";

        $fila = $this->select($sql, array($this->matricula));

        if (!empty($fila)) {
            $datos = [
                'matricula'             => $fila['matricula'],
                'nombre'                => $fila['nombre'],
                'primer_apellido'       => $fila['primer_apellido'],
                'segundo_apellido'      => $fila['segundo_apellido'] ?? '',
                'periodo'               => $fila['periodo'] ?? '',
                'promedio'              => $fila['promedio'] ?? '',
                'licenciatura'          => $fila['licenciatura'],
                'entidad'               => $fila['entidad'] ?? '',
                'colonia_localidad'     => $fila['colonia_localidad'] ?? '',
                'direccion_calle'       => $fila['direccion_calle'] ?? '',
                'municipio'             => $fila['municipio'] ?? '',
                'cp'                    => $fila['cp'] ?? '',
                'telefono_padre_tutor'  => $fila['telefono_padre_tutor'] ?? '',
                'telefono_celular'      => $fila['telefono_celular'] ?? '',
                'correo_institucional'  => $fila['correo_institucional'] ?? ''
            ];

            return [
                'encontrado'  => true,
                'datos'       => $datos,
                'clave_prog'  => $fila['clave_dep'] ?? null
            ];
        }

        return [
            'encontrado'  => false,
            'datos'       => [],
            'clave_prog'  => null
        ];
    }
}
?>
