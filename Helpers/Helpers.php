<?php
	//Retorna la url del proyecto
	function base_url()
	{
		return BASE_URL;
	}
	//Retorna la url de Assets
	function media()
	{
		return BASE_URL."/Assets";
	}
	
	function construir_url_carta(
    string $matricula,
    int $claveProceso,
    string $fecha
	): string {
    return base_url() .
        '/registrarproceso/carta?matricula=' .
        rawurlencode($matricula) .
        '&clave_procs=' .
        rawurlencode((string) $claveProceso) .
        '&fecha=' .
        rawurlencode($fecha);
}
?>
