<?php
	require_once("Models/CL_ALUMNO.php");
	require_once("Models/CL_PROCESO.php");
	require_once("Models/CL_DEPENDENCIA.php");
	require_once("Models/CL_ALUMNO_PROCESO.php");
    require_once("Models/CL_CARTA_PRESENTACION.php");

	class RegistrarProceso extends Controllers{

		public $obj_alumn;
		public $obj_procs;
		public $obj_dep;
		public $obj_alumn_procs;
        public $obj_carta_presentacion;
        
		public function __construct()
		{
			session_start();
			parent::__construct();
			$this->obj_alumn           = new CL_ALUMNO();
			$this->obj_procs           = new CL_PROCESO();
			$this->obj_dep             = new CL_DEPENDENCIA();
			$this->obj_alumn_procs     = new CL_ALUMNO_PROCESO();
            $this->obj_carta_presentacion = new CL_CARTA_PRESENTACION();
		}

        //////REVISAR ESTE MÉTODO
		public function registrarProceso()
		{
			$data['page_tag']   = "Registro de Servicio Social / Práctica Profesional";
			$data['page_title'] = "REGISTRO DE SERVICIO SOCIAL / PRÁCTICA PROFESIONAL";
			$data['page_name']  = "registrarproceso";

			$this->views->getView($this,"IRP01",$data);
		}


        public function carta()
    {
        $data['page_tag'] = "Generar carta de presentación";
        $data['page_title'] = "CARTA DE PRESENTACIÓN";
        $data['page_name'] = "IRP02";
        $data['matricula'] = trim($_GET['matricula'] ?? '');
        $data['clave_procs'] = trim($_GET['clave_procs'] ?? '');
        $data['fecha'] = trim($_GET['fecha'] ?? '');

        $this->views->getView($this, "IRP02", $data);
    }

        //////////////////////////////////////////////////////////////////
		public function busc_matr()
		{
           header('Content-Type: application/json');

           $v_matr = trim($_REQUEST['matricula'] ?? '');
           if (empty($v_matr)) {
               echo json_encode(array(
                 'success' => false,
                 'codigo'  => 'MEMB00',
                 'mensaje' => MENSAJES['MEMB00']
                ), JSON_UNESCAPED_UNICODE);
                die();

            } else {
                
                 $this->obj_alumn->set_matricula($v_matr);
                 $resultado = $this->obj_alumn->consultar_matr();
                 $v_busc_matr  = $resultado['encontrado'];
                 $datos_alumno = $resultado['datos'];
                 $registroExistente = $this->obj_alumn_procs->consultar_registro($v_matr);

                 if (!empty($registroExistente)) {
                      echo json_encode(array(
                      'success' => true,
                      'codigo' => 'MEMB02',
                      'mensaje' => MENSAJES['MEMB02'],
                      'registro_existente' => true,
                      'redirect_url' => construir_url_carta(
                           $registroExistente['ALUMNO_matricula'],
                           (int) $registroExistente['PROCESO_clave'],
                           $registroExistente['fecha']
                     )
                    ), JSON_UNESCAPED_UNICODE);
                 die();
                 }

                 if ($v_busc_matr == false) {
				// Si (bandera v_busc_matr = FALSO) ENTONCES el sistema muestra MEMB01
				echo json_encode(array(
					'success' => false,
					'codigo'  => 'MEMB01',
					'mensaje' => MENSAJES['MEMB01']
				), JSON_UNESCAPED_UNICODE);
				die();
			}else{

                 $verificacion = $this->obj_alumn_procs->verificar_registro($v_matr);
                 if ($verificacion === true) {

                    echo json_encode(array(
                      'success' => false,
                      'codigo'  => 'MEMB02',
                      'mensaje' => MENSAJES['MEMB02']
                 ), JSON_UNESCAPED_UNICODE);
                    die();

                 } else {

                    $v_lista_dep   = $this->obj_dep->consultar_dep();
                    $v_lista_procs = $this->obj_procs->consultar_procs();
             
                    echo json_encode(array(
                      'success'       => true,
				      'datos_alumno'  => $datos_alumno,
				      'dependencias'  => $v_lista_dep,
				      'procesos'      => $v_lista_procs
                    ), JSON_UNESCAPED_UNICODE);
                    die();
                 }
            }
         }
	    }
	    //////////////////////////////////////////////////////////////////////////////
		public function reg_procs()
{
    header('Content-Type: application/json');

    header('Content-Type: application/json');
            $v_clave_procs = trim($_POST['clave_procs'] ?? '');
            $v_clave_dep   = trim($_POST['clave_dep'] ?? '');
            $v_matr        = trim($_POST['matricula'] ?? '');

    $v_campos_completos = !(
        empty($v_clave_dep) ||
        empty($v_clave_procs) ||
        empty($v_matr)
    );

    if (!$v_campos_completos) {
        echo json_encode(array(
            'success' => false,
            'codigo'  => 'MERP02',
            'mensaje' => MENSAJES['MERP02']
        ), JSON_UNESCAPED_UNICODE);

        die();
    } else {
        $v_clave_procs = (int) $v_clave_procs;
        $v_clave_dep = (int) $v_clave_dep;

        $resultadoRegistro = $this->obj_alumn_procs->registrar_proceso( $v_clave_procs, $v_clave_dep, $v_matr);

        if ($resultadoRegistro === 'registro_exitoso') {
            echo json_encode(array(
                'success' => true,
                'codigo'  => 'MRP01',
                'mensaje' => MENSAJES['MRP01'],
                'redirect_url' =>construir_url_carta(
                        $v_matr,
                        $v_clave_procs,
                        date('Y-m-d')
                    )
            ), JSON_UNESCAPED_UNICODE);

        die();

        } else {
            echo json_encode(array(
                'success' => false,
                'codigo'  => 'MERP04',
                'mensaje' => MENSAJES['MERP04']
            ), JSON_UNESCAPED_UNICODE);
        }
    }

    die();
}

        public function gen_carta()
    {
        header('Content-Type: application/json');

        $v_matr = trim($_POST['matricula'] ?? '');
        $v_clave_procs = trim($_POST['clave_procs'] ?? '');
        $v_fecha = trim($_POST['fecha'] ?? '');
        $fechaProceso = DateTime::createFromFormat('!Y-m-d', $v_fecha);

        if (
        $v_matr === '' ||
        $v_clave_procs === '' ||
        $fechaProceso === '' ||
        $fechaProceso->format('Y-m-d') !== $v_fecha
    ) {
        echo json_encode(array(
            'success' => false,
            'codigo' => 'MECG01',
            'mensaje' => MENSAJES['MECG01']
        ), JSON_UNESCAPED_UNICODE);

        die();
    }

    $v_clave_procs = (int) $v_clave_procs;

    $this->obj_alumn->set_matricula($v_matr);

    $datos_alumn = $this->obj_alumn->consultar_matr();

    if (!$datos_alumn['encontrado']) {
        echo json_encode(array(
            'success' => false,
            'codigo' => 'MECG02',
            'mensaje' => MENSAJES['MECG02']
        ), JSON_UNESCAPED_UNICODE);

        die();
    }

    /*
     * Consultar el proceso y la dependencia.
     */
    $datos_dep = $this->obj_dep->busc_dep_esp($fechaProceso, $v_clave_procs, $v_matr);

    if (empty($datos_dep)) {
        echo json_encode(array(
            'success' => false,
            'codigo' => 'MECG03',
            'mensaje' => MENSAJES['MECG03']
        ), JSON_UNESCAPED_UNICODE);

        die();
    }

    
    $datos_carta = array(
        'matricula' => $v_matr,
        'clave_proceso' => $v_clave_procs,
        'fecha_proceso' => $fechaProceso,

        'nombre_alumno' =>
            $datos_alumn['datos']['nombre'] ?? '',

        'primer_apellido' =>
            $datos_alumn['datos']['primer_apellido'] ?? '',

        'segundo_apellido' =>
            $datos_alumn['datos']['segundo_apellido'] ?? '',

        'licenciatura' =>
            $datos_alumn['datos']['licenciatura'] ?? '',

        'nombre_proceso' =>
            $datos_dep['nombre_proceso'] ?? '',

        'nombre_dependencia' =>
            $datos_dep['nombre'] ?? '',

        'titular' =>
            $datos_dep['titular'] ?? '',

        'direccion_dependencia' =>
            $datos_dep['direccion'] ?? ''
    );
    
    $resultadoCarta = $this->obj_carta_presentacion->generarcarta($datos_carta);

    if ($resultadoCarta['success'] === false) {
         echo json_encode(array(
        'success' => false,
        'codigo' => $resultadoCarta['codigo'],
        'mensaje' => $resultadoCarta['mensaje']
    ), JSON_UNESCAPED_UNICODE);

    die();
    }

    echo json_encode(array(
        'success' => true,
        'codigo' => 'MCG01',
        'mensaje' =>
            $resultadoCarta['mensaje'],
        'pdf_url' =>
            $resultadoCarta['ruta_publica']
    ), JSON_UNESCAPED_UNICODE);

    die();
}
    }    
?>
