<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['page_tag'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= media() ?>/css/RegistroProceso/registrarproceso.css?v=20260824">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body
    data-generar-carta-url="<?= base_url() ?>/registrarproceso/gen_carta"
    data-matricula="<?= htmlspecialchars($data['matricula'], ENT_QUOTES, 'UTF-8') ?>"
    data-clave-procs="<?= htmlspecialchars($data['clave_procs'], ENT_QUOTES, 'UTF-8') ?>"
    data-fecha="<?= htmlspecialchars($data['fecha'], ENT_QUOTES, 'UTF-8') ?>"
>
<div class="container mt-4 mb-4">
    <h2 class="text-center mb-4">
        <?= htmlspecialchars($data['page_title'], ENT_QUOTES, 'UTF-8') ?>
    </h2>

    <div class="seccion">
        <h5>Proceso registrado</h5>
        <div class="row">
            <div class="col-md-4">
                <strong>Matrícula:</strong>
                <span id="et_matricula"><?= htmlspecialchars($data['matricula'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="col-md-4">
                <strong>Proceso:</strong>
                <span id="et_clave_procs"><?= htmlspecialchars($data['clave_procs'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="col-md-4">
                <strong>Fecha:</strong>
                <span id="et_fecha"><?= htmlspecialchars($data['fecha'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="button" class="btn btn-primary" id="bot_gen_carta">
                Generar carta
            </button>
        </div>
    </div>

    <div id="contenedor-carta" class="seccion oculto">
        <h5>Carta de presentación</h5>
        <iframe
            id="visor_carta"
            class="visor-carta"
            title="Carta de presentación"
        ></iframe>
    </div>
</div>

<script src="<?= media() ?>/Js/RegistrarProceso/IRP02.js?v=20260824"></script>
</body>
</html>