class IRP01 {
    constructor() {
        // Rutas proporcionadas por la vista PHP.
        this.buscar_matricula_url = $('body').data('buscar-matricula-url');
        this.registrar_proceso_url = $('body').data('registrar-proceso-url');

        // Botones.
        this.bot_busc_matr = $('#bot_busc_matr');
        this.bot_reg_procs = $('#bot_reg_procs');
        this.bot_canc_reg_procs = $('#bot_canc_reg_procs');

        // Campos del alumno.
        this.camp_matr = $('#camp_matr');
        this.camp_nom_alumn = $('#camp_nom_alumn');
        this.camp_alumn_direc = $('#camp_alumn_direc');
        this.camp_licenciatura = $('#camp_licenciatura');
        this.camp_alumn_ent = $('#camp_alumn_ent');
        this.camp_periodo = $('#camp_periodo');
        this.camp_alumn_mun = $('#camp_alumn_mun');
        this.camp_promedio = $('#camp_promedio');
        this.camp_alumn_loc = $('#camp_alumn_loc');
        this.camp_cp = $('#camp_cp');
        this.camp_alumn_tel_cel = $('#camp_alumn_tel_cel');
        this.camp_tel_tut = $('#camp_tel_tut');
        this.camp_alumn_corr = $('#camp_alumn_corr');

        // Proceso y dependencia.
        this.comp_procs = $('#comp_procs');
        this.comp_dep = $('#comp_dep');
        this.camp_dep_titular = $('#camp_dep_titular');
        this.camp_dep_direccion = $('#camp_dep_direccion');

        // Contenedor de la información encontrada.
        this.contenedor_completo = $('#contenedor-completo');

        this.registrar_eventos();
    }

    // -----------------------------------------------------------------
    // Registro de eventos de la interfaz.
    // -----------------------------------------------------------------
    registrar_eventos() {
        this.comp_dep.on('change', () => this.change_comp_dep());
        this.bot_busc_matr.on('click', () => this.click_bot_busc_matr());
        this.bot_reg_procs.on('click', () => this.click_bot_reg_procs());
        this.bot_canc_reg_procs.on('click', () => this.click_bot_canc_reg_procs());
    }

    // -----------------------------------------------------------------
    // Getters y setters de los campos de entrada.
    // -----------------------------------------------------------------
    get_camp_matr() {
        return this.camp_matr.val().trim();
    }

    set_camp_matr(matricula) {
        this.camp_matr.val(matricula || '');
    }

    get_comp_procs() {
        return this.comp_procs.val();
    }

    set_comp_procs(clave_proceso) {
        this.comp_procs.val(clave_proceso || '');
    }

    get_comp_dep() {
        return this.comp_dep.val();
    }

    set_comp_dep(clave_dependencia) {
        this.comp_dep.val(clave_dependencia || '');
    }

    // -----------------------------------------------------------------
    // Setters de los campos informativos del alumno y la dependencia.
    // -----------------------------------------------------------------
    set_camp_nom_alumn(nombre) {
        this.camp_nom_alumn.val(nombre || '');
    }

    set_camp_alumn_direc(direccion) {
        this.camp_alumn_direc.val(direccion || '');
    }

    set_camp_licenciatura(licenciatura) {
        this.camp_licenciatura.val(licenciatura || '');
    }

    set_camp_alumn_ent(entidad) {
        this.camp_alumn_ent.val(entidad || '');
    }

    set_camp_periodo(periodo) {
        this.camp_periodo.val(periodo || '');
    }

    set_camp_alumn_mun(municipio) {
        this.camp_alumn_mun.val(municipio || '');
    }

    set_camp_promedio(promedio) {
        this.camp_promedio.val(promedio || '');
    }

    set_camp_alumn_loc(localidad) {
        this.camp_alumn_loc.val(localidad || '');
    }

    set_camp_cp(cp) {
        this.camp_cp.val(cp || '');
    }

    set_camp_alumn_tel_cel(telefono) {
        this.camp_alumn_tel_cel.val(telefono || '');
    }

    set_camp_tel_tut(telefono) {
        this.camp_tel_tut.val(telefono || '');
    }

    set_camp_alumn_corr(correo) {
        this.camp_alumn_corr.val(correo || '');
    }

    set_camp_dep_titular(titular) {
        this.camp_dep_titular.val(titular || '');
    }

    set_camp_dep_direccion(direccion) {
        this.camp_dep_direccion.val(direccion || '');
    }

    // -----------------------------------------------------------------
    // Operaciones visuales de IRP01.
    // -----------------------------------------------------------------
    set_datos_alumno(datos) {
        datos = datos || {};

        var nombre_completo =
            (datos.nombre || '') + ' ' +
            (datos.primer_apellido || '') + ' ' +
            (datos.segundo_apellido || '');

        this.set_camp_nom_alumn(nombre_completo.trim());
        this.set_camp_alumn_direc(datos.direccion_calle);
        this.set_camp_licenciatura(datos.licenciatura);
        this.set_camp_alumn_ent(datos.entidad);
        this.set_camp_periodo(datos.periodo);
        this.set_camp_alumn_mun(datos.municipio);
        this.set_camp_promedio(datos.promedio);
        this.set_camp_alumn_loc(datos.colonia_localidad);
        this.set_camp_cp(datos.cp);
        this.set_camp_alumn_tel_cel(datos.telefono_celular);
        this.set_camp_tel_tut(datos.telefono_padre_tutor);
        this.set_camp_alumn_corr(datos.correo_institucional);
    }

    cargar_procesos(procesos) {
        this.comp_procs.empty().append(
            $('<option>', { value: '', text: 'Seleccione...' })
        );

        $.each(procesos || [], (_, proceso) => {
            if (proceso.clave !== undefined && proceso.nombre !== undefined) {
                this.comp_procs.append(
                    $('<option>', {
                        value: proceso.clave,
                        text: proceso.nombre
                    })
                );
            }
        });
    }

    cargar_dependencias(dependencias) {
        this.comp_dep.empty().append(
            $('<option>', { value: '', text: 'Seleccione...' })
        );

        $.each(dependencias || [], (_, dependencia) => {
            if (dependencia.clave !== undefined && dependencia.nombre !== undefined) {
                this.comp_dep.append(
                    $('<option>', {
                        value: dependencia.clave,
                        text: dependencia.nombre
                    }).data({
                        titular: dependencia.titular || '',
                        direccion: dependencia.direccion || ''
                    })
                );
            }
        });
    }

    mostrar_mensaje(mensaje) {
        alert(mensaje);
    }

    mostrar_datos() {
        this.contenedor_completo.removeClass('oculto');
    }

    ocultar_datos() {
        this.contenedor_completo.addClass('oculto');
    }

    set_estado_bot_busc_matr(buscando) {
        this.bot_busc_matr
            .prop('disabled', buscando)
            .text(buscando ? 'Buscando...' : 'Buscar');
    }

    set_estado_bot_reg_procs(registrando) {
        this.bot_reg_procs
            .prop('disabled', registrando)
            .text(registrando ? 'Registrando...' : 'Registrar');
    }

    limpiar_campos() {
        this.set_camp_matr('');
        this.set_camp_nom_alumn('');
        this.set_camp_alumn_direc('');
        this.set_camp_licenciatura('');
        this.set_camp_alumn_ent('');
        this.set_camp_periodo('');
        this.set_camp_alumn_mun('');
        this.set_camp_promedio('');
        this.set_camp_alumn_loc('');
        this.set_camp_cp('');
        this.set_camp_alumn_tel_cel('');
        this.set_camp_tel_tut('');
        this.set_camp_alumn_corr('');
        this.set_camp_dep_titular('');
        this.set_camp_dep_direccion('');
        this.cargar_procesos([]);
        this.cargar_dependencias([]);
    }

    // -----------------------------------------------------------------
    // Evento: cambio de dependencia.
    // -----------------------------------------------------------------
    change_comp_dep() {
        var dependencia_seleccionada = this.comp_dep.find('option:selected');
        this.set_camp_dep_titular(dependencia_seleccionada.data('titular'));
        this.set_camp_dep_direccion(dependencia_seleccionada.data('direccion'));
    }

    // -----------------------------------------------------------------
    // Evento: buscar matrícula.
    // -----------------------------------------------------------------
    click_bot_busc_matr() {
        var v_matr = this.get_camp_matr();

        if (v_matr === '') {
            this.mostrar_mensaje('Por favor ingrese una matrícula.');
            return;
        }

        this.set_estado_bot_busc_matr(true);

        $.post(
            this.buscar_matricula_url,
            { matricula: v_matr },
            (response) => {
                this.set_estado_bot_busc_matr(false);

                if (response.redirect_url) {
                    this.mostrar_mensaje(response.mensaje);
                    window.location.href = response.redirect_url;
                    return;
                }

                if (response.success) {
                    this.set_datos_alumno(response.datos_alumno);
                    this.cargar_procesos(response.procesos);
                    this.cargar_dependencias(response.dependencias);
                    this.mostrar_datos();
                } else {
                    this.ocultar_datos();
                    this.mostrar_mensaje(
                        response.mensaje || 'Matrícula no encontrada.'
                    );
                }
            },
            'json'
        ).fail(() => {
            this.set_estado_bot_busc_matr(false);
            this.mostrar_mensaje('Error de conexión con el servidor.');
        });
    }

    // -----------------------------------------------------------------
    // Evento: registrar proceso.
    // -----------------------------------------------------------------
    click_bot_reg_procs() {
        var v_matr = this.get_camp_matr();

        if (v_matr === '') {
            this.mostrar_mensaje('Debe buscar una matrícula válida primero.');
            return;
        }

        var v_clave_procs = this.get_comp_procs();
        var v_clave_dep = this.get_comp_dep();

        if (v_clave_procs === '' || v_clave_dep === '') {
            this.mostrar_mensaje('Campos vacíos, necesitas complementar.');
            return;
        }

        this.set_estado_bot_reg_procs(true);

        $.post(
            this.registrar_proceso_url,
            {
                matricula: v_matr,
                clave_procs: v_clave_procs,
                clave_dep: v_clave_dep
            },
            (response) => {
                this.set_estado_bot_reg_procs(false);
                this.mostrar_mensaje(
                    response.mensaje ||
                    (response.success
                        ? 'Trámite registrado con éxito.'
                        : 'Error al registrar el trámite.')
                );

                if (response.success) {
                    if (response.redirect_url) {
                        window.location.href = response.redirect_url;
                        return;
                    }

                    this.click_bot_canc_reg_procs();
                }
            },
            'json'
        ).fail(() => {
            this.set_estado_bot_reg_procs(false);
            this.mostrar_mensaje('Error de conexión con el servidor.');
        });
    }

    // -----------------------------------------------------------------
    // Evento: cancelar registro.
    // -----------------------------------------------------------------
    click_bot_canc_reg_procs() {
        this.limpiar_campos();
        this.ocultar_datos();
    }
}

$(document).ready(function() {
    // La instancia corresponde a IRP01:obj_irp01 en los diagramas UML.
    window.obj_irp01 = new IRP01();
});