<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['page_tag'] ?></title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= media() ?>/css/RegistroProceso/IRP01.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body
    data-buscar-matricula-url="<?= base_url() ?>/registrarproceso/busc_matr"
    data-registrar-proceso-url="<?= base_url() ?>/registrarproceso/reg_procs"
>
<div class="container mt-4">
    <h2 id="et_tit_reg" class="text-center mb-4"><?= $data['page_title'] ?></h2>

    <!-- Sección: Búsqueda de matrícula (única visible al iniciar, según precondición del CU) -->
    <div class="seccion">
        <h5 id="et_ds_alumn">Información del Alumno</h5>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label id="et_matr" for="camp_matr" class="etiqueta-campo">Matrícula:</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="camp_matr" name="camp_matr" placeholder="Ingrese matrícula">
                    <div class="input-group-append">
                        <button class="btn btn-primary" id="bot_busc_matr" type="button">Buscar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor que se muestra solo después de una búsqueda exitosa -->
    <div id="contenedor-completo" class="oculto">
        <div class="seccion">
            <h5>Datos del Alumno</h5>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label id="et_nom_alumn" for="camp_nom_alumn" class="etiqueta-campo">Nombre:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_nom_alumn" name="camp_nom_alumn" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label id="et_alumn_direc" for="camp_alumn_direc" class="etiqueta-campo">Dirección:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_direc" name="camp_alumn_direc" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label id="et_licenciatura" for="camp_licenciatura" class="etiqueta-campo">Licenciatura:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_licenciatura" name="camp_licenciatura" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label id="et_alumn_ent" for="camp_alumn_ent" class="etiqueta-campo">Entidad:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_ent" name="camp_alumn_ent" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label id="et_periodo" for="camp_periodo" class="etiqueta-campo">Período:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_periodo" name="camp_periodo" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label id="et_alumn_muni" for="camp_alumn_mun" class="etiqueta-campo">Municipio:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_mun" name="camp_alumn_mun" readonly>
                </div>
                <div class="form-group col-md-2">
                    <label id="et_promedio" for="camp_promedio" class="etiqueta-campo">Promedio:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_promedio" name="camp_promedio" readonly>
                </div>
                <div class="form-group col-md-2">
                    <label id="et_alumn_loc" for="camp_alumn_loc" class="etiqueta-campo">Colonia/Localidad:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_loc" name="camp_alumn_loc" readonly>
                </div>
                <div class="form-group col-md-2">
                    <label id="et_cp" for="camp_cp" class="etiqueta-campo">C.P.:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_cp" name="camp_cp" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label id="et_alumn_tel_cel" for="camp_alumn_tel_cel" class="etiqueta-campo">Teléfono celular:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_tel_cel" name="camp_alumn_tel_cel" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label id="et_tel_tut" for="camp_tel_tut" class="etiqueta-campo">Teléfono padre o tutor:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_tel_tut" name="camp_tel_tut" readonly>
                </div>
                <div class="form-group col-md-4">
                    <label id="et_alumn_corr" for="camp_alumn_corr" class="etiqueta-campo">Correo electrónico:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_alumn_corr" name="camp_alumn_corr" readonly>
                </div>
            </div>
        </div>

        <!-- Sección: Proceso -->
        <div class="seccion">
            <h5 id="et_ds_prcs">Proceso</h5>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="comp_procs" class="etiqueta-campo">Selecciona tu proceso:</label>
                    <select class="form-control" id="comp_procs" name="comp_procs">
                        <option value="">Seleccione...</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Sección: Datos de la dependencia receptora -->
        <div class="seccion">
            <h5 id="et_ds_dep_rec">Datos de la dependencia receptora</h5>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="comp_dep" class="etiqueta-campo">Selecciona Dependencia/Institución:</label>
                    <select class="form-control" id="comp_dep" name="comp_dep">
                        <option value="">Seleccione...</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="etiqueta-campo">Titular:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_dep_titular" readonly>
                </div>
                <div class="form-group col-md-8">
                    <label class="etiqueta-campo">Dirección:</label>
                    <input type="text" class="form-control campo-lectura" id="camp_dep_direccion" readonly>
                </div>
            </div>
        </div>

        <!-- Botones de acción -->
        <div class="text-center mt-4">
            <button class="btn btn-success" id="bot_reg_procs">Registrar</button>
            <button class="btn btn-secondary" id="bot_canc_reg_procs">Cancelar</button>
        </div>
    </div>
</div>

<script src="<?= media() ?>/Js/RegistrarProceso/IRP01.js"></script>
</body>
</html>