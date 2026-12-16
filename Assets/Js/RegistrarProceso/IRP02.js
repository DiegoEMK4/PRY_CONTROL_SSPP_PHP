class IRP02 {
    constructor() {
        this.generar_carta_url =
            $('body').data('generar-carta-url');

        this.matricula = String(
            $('body').data('matricula') || ''
        );

        this.clave_procs = String(
            $('body').data('clave-procs') || ''
        );

        this.fecha = String(
            $('body').data('fecha') || ''
        );

        this.bot_gen_carta = $('#bot_gen_carta');
        this.contenedor_carta = $('#contenedor-carta');
        this.visor_carta = $('#visor_carta');

        this.registrar_eventos();
    }

    registrar_eventos() {
        this.bot_gen_carta.on('click', () => {
            this.click_bot_gen_carta();
        });
    }

    mostrar_mensaje(mensaje) {
        alert(mensaje);
    }

    set_estado_bot_gen_carta(generando) {
        this.bot_gen_carta
            .prop('disabled', generando)
            .text(
                generando
                    ? 'Generando...'
                    : 'Generar carta'
            );
    }

    mostrar_carta(pdfUrl) {
        this.visor_carta.attr('src', pdfUrl);
        this.contenedor_carta.removeClass('oculto');
    }

    click_bot_gen_carta() {
        if (
            this.matricula === '' ||
            this.clave_procs === '' ||
            this.fecha === ''
        ) {
            this.mostrar_mensaje(
                'No se identificó correctamente el proceso registrado.'
            );

            return;
        }

        this.set_estado_bot_gen_carta(true);

        $.post(
            this.generar_carta_url,
            {
                matricula: this.matricula,
                clave_procs: this.clave_procs,
                fecha: this.fecha
            },
            (response) => {
                this.set_estado_bot_gen_carta(false);

                this.mostrar_mensaje(
                    response.mensaje ||
                    (
                        response.success
                            ? 'Carta generada correctamente.'
                            : 'No se pudo generar la carta.'
                    )
                );

                if (
                    response.success &&
                    response.pdf_url
                ) {
                    this.mostrar_carta(
                        response.pdf_url
                    );
                }
            },
            'json'
        ).fail((xhr) => {
    this.set_estado_bot_gen_carta(false);

    console.error(
        'Error en gen_carta:',
        xhr.status,
        xhr.responseText
    );

    this.mostrar_mensaje(
        'Error de conexión con el servidor.'
    );
});
    }
}

$(document).ready(function () {
    window.obj_irp02 = new IRP02();
});