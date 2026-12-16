<?php

require_once __DIR__ . '/../Helpers/CartaPresentacionPDF.php';

class CL_CARTA_PRESENTACION extends Mysql
{
    private DateTime $fecha_emision;
    private string $destinatario;

    public function set_fecha_emision(DateTime $fecha_emision) {
        $this->fecha_emision = $fecha_emision;
    }

    public function get_fecha_emision(): DateTime{
        return $this->fecha_emision;
    }

    public function set_destinatario(string $destinatario) {
        $this->destinatario = trim($destinatario);
    }

    public function get_destinatario(): string{
        return $this->destinatario;
    }

    public function generarcarta(array $datosCarta): array {
    if (empty($datosCarta)) {
        return array(
            'success' => false,
            'codigo' => 'MECG04',
            'mensaje' => MENSAJES['MECG04']
        );
    }

    /*
     * Recuperar los datos enviados por el controlador.
     */
    $matricula =
        $datosCarta['matricula'] ?? '';

    $claveProceso =
        (int) ($datosCarta['clave_proceso'] ?? 0);

    $fechaProceso =
        $datosCarta['fecha_proceso'] ?? null;

    /*
     * Validar los datos principales del alumno-proceso.
     */
    if (
        $matricula === '' ||
        $claveProceso <= 0 ||
        !($fechaProceso instanceof DateTime)
    ) {
        return array(
            'success' => false,
            'codigo' => 'MECG01',
            'mensaje' => MENSAJES['MECG01']
        );
    }

    /*
     * Establecer los atributos propios de
     * CARTA_PRESENTACION.
     */
    $this->set_fecha_emision(
        new DateTime()
    );

    $this->set_destinatario(
        $datosCarta['titular'] ?? ''
    );

    if ($this->destinatario === '') {
        return array(
            'success' => false,
            'codigo' => 'MECG05',
            'mensaje' => MENSAJES['MECG05']
        );
    }

    if (
        mb_strlen(
            $this->destinatario,
            'UTF-8'
        ) > 39
    ) {
        return array(
            'success' => false,
            'codigo' => 'MECG06',
            'mensaje' => MENSAJES['MECG06']
        );
    }

    /*
     * Preparar fechas.
     */
    $fechaProcesoTexto =
        $fechaProceso->format('Y-m-d');

    $fechaEmisionBD =
        $this->fecha_emision->format('Y-m-d');

    $fechaEmisionTexto =
        $this->fecha_emision->format('d/m/Y');

    /*
     * Recuperar los datos del proceso
     * y de la dependencia.
     */
    $nombreProceso =
        $datosCarta['nombre_proceso'] ?? '';

    $nombreDependencia =
        $datosCarta['nombre_dependencia'] ?? '';

    $direccionDependencia =
        $datosCarta['direccion_dependencia'] ?? '';

    /*
     * Determinar la carpeta correspondiente
     * al proceso.
     */
    $nombreProcesoMinusculas =
        mb_strtolower(
            $nombreProceso,
            'UTF-8'
        );

    if (
        strpos(
            $nombreProcesoMinusculas,
            'servicio social'
        ) !== false
    ) {
        $siglasProceso = 'SS';
    } elseif (
        strpos(
            $nombreProcesoMinusculas,
            'practica profesional'
        ) !== false ||
        strpos(
            $nombreProcesoMinusculas,
            'práctica profesional'
        ) !== false
    ) {
        $siglasProceso = 'PP';
    } else {
        $siglasProceso = 'GEN';
    }

    /*
     * Limpiar la matrícula para utilizarla
     * en los nombres de carpetas y archivos.
     */
    $matriculaSegura = preg_replace(
        '/[^A-Za-z0-9_-]/',
        '',
        $matricula
    );

    if ($matriculaSegura === '') {
        return array(
            'success' => false,
            'codigo' => 'MECG01',
            'mensaje' => MENSAJES['MECG01']
        );
    }

    /*
     * Construir los nombres y rutas.
     */
    $nombreCarpeta =
        $matriculaSegura . '_' .
        $claveProceso . '_' .
        $fechaProcesoTexto;

    $nombreArchivo =
        'carta_presentacion_' .
        $nombreCarpeta .
        '.pdf';

    $rutaRelativaArchivo =
        $siglasProceso . '/' .
        EST_INICIO . '/' .
        'Carta_Compromiso/' .
        $nombreCarpeta . '/' .
        $nombreArchivo;

    $rutaCompletaArchivo =
        DOCUMENTOS_PATH .
        str_replace(
            '/',
            DIRECTORY_SEPARATOR,
            $rutaRelativaArchivo
        );

    $rutaPublica =
        base_url() .
        '/Documentos/' .
        $rutaRelativaArchivo;

    /*
     * Comprobar si la carta ya está registrada.
     */
    $cartaExistente = $this->select(
        "SELECT fecha_emision
         FROM CARTA_PRESENTACION
         WHERE ALUMNO_PROCESO_ALUMNO_matricula = ?
           AND ALUMNO_PROCESO_PROCESO_clave = ?
           AND ALUMNO_PROCESO_fecha = ?
         LIMIT 1",
        array(
            $matricula,
            $claveProceso,
            $fechaProcesoTexto
        )
    );

    /*
     * Si existen el registro y el archivo,
     * devolver la carta sin volver a generarla.
     */
    if (
        !empty($cartaExistente) &&
        is_file($rutaCompletaArchivo)
    ) {
        return array(
            'success' => true,
            'mensaje' => MENSAJES['MCG02'],
            'ruta_publica' => $rutaPublica
        );
    }

    $nuevoRegistro =
        empty($cartaExistente);

    /*
     * Registrar la carta antes de generar
     * el archivo PDF.
     */
    if ($nuevoRegistro) {
        try {
            $registrada = $this->insert(
                "INSERT INTO CARTA_PRESENTACION (
                    fecha_emision,
                    destinatario,
                    ALUMNO_PROCESO_ALUMNO_matricula,
                    ALUMNO_PROCESO_PROCESO_clave,
                    ALUMNO_PROCESO_fecha
                ) VALUES (?, ?, ?, ?, ?)",
                array(
                    $fechaEmisionBD,
                    $this->destinatario,
                    $matricula,
                    $claveProceso,
                    $fechaProcesoTexto
                )
            );
        } catch (PDOException $e) {
            error_log(
                'CL_CARTA_PRESENTACION::generarcarta: ' .
                $e->getMessage()
            );

            return array(
                'success' => false,
                'codigo' => 'MECG07',
                'mensaje' => MENSAJES['MECG07']
            );
        }

        if (!$registrada) {
            return array(
                'success' => false,
                'codigo' => 'MECG07',
                'mensaje' => MENSAJES['MECG07']
            );
        }
    }

    /*
     * Solicitar al helper la construcción
     * del contenido del PDF.
     */
    $pdf = CartaPresentacionPDF::construir(
        $fechaEmisionTexto,
        $this->destinatario,
        $nombreDependencia,
        $direccionDependencia,
        $nombreProceso,
        $matricula,
        array(
            'nombre' =>
                $datosCarta['nombre_alumno'] ?? '',

            'primer_apellido' =>
                $datosCarta['primer_apellido'] ?? '',

            'segundo_apellido' =>
                $datosCarta['segundo_apellido'] ?? '',

            'licenciatura' =>
                $datosCarta['licenciatura'] ?? ''
        )
    );

    /*
     * Guardar el PDF. SimplePDF crea
     * automáticamente las carpetas necesarias.
     */
    if (!$pdf->guardar($rutaCompletaArchivo)) {
        /*
         * Si el registro fue creado en esta ejecución,
         * eliminarlo para no dejar una carta sin PDF.
         */
        if ($nuevoRegistro) {
            $this->delete(
                "DELETE FROM CARTA_PRESENTACION
                 WHERE fecha_emision = ?",
                array(
                    $fechaEmisionBD
                )
            );
        }

        return array(
            'success' => false,
            'codigo' => 'MECG08',
            'mensaje' => MENSAJES['MECG08']
        );
    }

    /*
     * Devolver la URL que IRP02 mostrará
     * dentro del iframe.
     */
    return array(
        'success' => true,
        'mensaje' => MENSAJES['MCG01'],
        'ruta_publica' => $rutaPublica
    );
}
}