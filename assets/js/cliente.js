$(document).ready(function () {

    const miTabla = instanciarDatatableGlobal('#tablaCliente');

    dibujarTabla(miTabla);

    const modal = $('#modalCliente');

    if (modal.length) {
        modal.on('show.bs.modal', event => {
            const boton = event.relatedTarget;
            AccionModal(boton);
        });

        $(modal).on("click", "button[name='tipoSolicitud']", function (event) {
            event.preventDefault();

            const esNatural = $('#persona_natural').is(':checked');

            const datos = {
                cod_cliente: $("#cod_cliente").val(),
                tipo_persona: esNatural ? 'remitente_natural' : 'remitente_juridico',
                doc_identidad: esNatural ? $("#cedula").val() : $("#rif").val(),
                razon_social: esNatural ? $("#nombre").val() : $("#razon_social").val(),
                apellido: esNatural ? $("#apellido").val() : $("#rif").val() + $("#razon_social").val(),
                telefono: $("#telefono").val(),
                email: $("#correo").val(),
                tipo_documento: esNatural ? $("#tipo_doc_natural").val() : $("#tipo_doc_juridico").val()
            };

            console.log(datos);

            const btnEnviar = this;
            const solicitud = $(this).val();

            const objmodal = bootstrap.Modal.getInstance(modal[0]) ?? null;
            ajaxEnvioDatosGlobal('cliente', solicitud, dibujarTabla, miTabla, datos, objmodal, btnEnviar);
        });
    }

    $("#tablaCliente tbody").on("click", ".btn-eliminar", function (event) {
        event.preventDefault();

        const cod_cliente = this.getAttribute("datos-cod-cliente");

        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success ms-2",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: false
        });

        swalWithBootstrapButtons.fire({
            title: "¿Está seguro que desea eliminar este registro?",
            text: "¡No podrás revertir esto!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Confirmar",
            cancelButtonText: "Cancelar",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxEnvioDatosGlobal('cliente', 'eliminar', dibujarTabla, miTabla, { cod_cliente: cod_cliente }, null, null);
            }
        });
    });

    radioClienteNatural.on('change', alternarCamposRemitente);
    radioClienteJuridico.on('change', alternarCamposRemitente);
});

const radioClienteNatural = $('form #persona_natural');
const radioClienteJuridico = $('form #persona_juridica');
const remitente_natural = $('#cliente_natural-fields');
const remitente_juridico = $('#cliente_juridico-fields');

function alternarCamposRemitente() {
    if (radioClienteNatural.is(':checked')) {
        remitente_natural.removeClass('d-none');
        remitente_juridico.addClass('d-none');
    } else if (radioClienteJuridico.is(':checked')) {
        remitente_natural.addClass('d-none');
        remitente_juridico.removeClass('d-none');
    }
}

function dibujarTabla(objTable) {
    const modulo = 'cliente';
    ajaxConsultarGlobal(modulo, (response) => {

        objTable.clear();

        let lista = Array.isArray(response) ? response : [];

        if (lista.length > 0) {
            $.each(lista, function (index, dato) {

                let nombreCompleto;

                if (dato.tipo_documento == 'V' || dato.tipo_documento == 'E') {
                    nombreCompleto = `${dato.razon_social} ${dato.apellido}`;
                } else {
                    nombreCompleto = `${dato.razon_social}`;
                }


                const fila = [
                    `${dato.tipo_documento}-${dato.doc_identidad}`,
                    nombreCompleto,
                    dato.telefono,
                    dato.email,
                    `<div class="text-center">${dato.tipo_documento}</div>`
                ];

                if (typeof ROL_USUARIO !== 'undefined' && ROL_USUARIO == '6') {
                    const botones = `
                        <div class="text-center">
                            <button type="button" class="btn btn-link text-secondary p-0 m-0 align-baseline me-2" title="Editar" data-bs-toggle="modal" data-bs-target="#modalCliente"
                                datos-cod-cliente="${dato.cod_cliente}"
                                datos-doc-identidad="${dato.doc_identidad}"
                                datos-razon-social="${dato.razon_social}"
                                datos-apellido="${dato.apellido ?? ''}"
                                datos-telefono="${dato.telefono}"
                                datos-email="${dato.email}"
                                datos-tipo-documento="${dato.tipo_documento}"
                                datos-estado="${dato.estado}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="#" class="text-secondary btn-eliminar"
                                datos-cod-cliente="${dato.cod_cliente}">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>`;
                    fila.push(botones);
                }

                objTable.row.add(fila);
            });
        }

        objTable.draw();
    });
}

function AccionModal(boton) {
    const encabezadoModal = $('#modalLabel');
    const botonModal = $('button[name="tipoSolicitud"]');

    const cod_cliente = $(boton).attr('datos-cod-cliente');
    const doc_identidad = $(boton).attr('datos-doc-identidad');
    const razon_social = $(boton).attr('datos-razon-social');
    const apellido = $(boton).attr('datos-apellido');
    const telefono = $(boton).attr('datos-telefono');
    const email = $(boton).attr('datos-email');
    const tipo_documento = $(boton).attr('datos-tipo-documento');
    const estado = $(boton).attr('datos-estado');

    const inputCodCliente = $('#cod_cliente');
    const inputCedula = $('#cedula');
    const inputNombre = $('#nombre');
    const inputApellido = $('#apellido');
    const selectTipoDocNatural = $('#tipo_doc_natural');

    const inputRif = $('#rif');
    const inputRazonSocial = $('#razon_social');
    const selectTipoDocJuridico = $('#tipo_doc_juridico');

    const inputTelefono = $('#telefono');
    const inputEmail = $('#correo');

    switch ($(boton).attr('title')) {
        case "Registrar":
            encabezadoModal.html('<i class="bi bi-person-plus me-2"></i> Registrar Cliente');
            botonModal.val("registrar");
            botonModal.html('<i class="bi bi-save"></i> Registrar');

            radioClienteNatural.prop('checked', true);
            radioClienteNatural.prop('disabled', false);
            radioClienteJuridico.prop('disabled', false);
            alternarCamposRemitente();

            inputCodCliente.val("");
            inputCedula.val("");
            inputNombre.val("");
            inputApellido.val("");
            selectTipoDocNatural.prop('selectedIndex', 0);

            inputRif.val("");
            inputRazonSocial.val("");
            selectTipoDocJuridico.prop('selectedIndex', 0);

            inputTelefono.val("");
            inputEmail.val("");
            break;

        case "Editar":
            encabezadoModal.html('<i class="bi bi-person-gear me-2"></i> Edición de Cliente');
            botonModal.val("editar");
            botonModal.html('<i class="bi bi-pencil"></i> Editar');

            const esJuridico = ['J', 'G', 'P'].includes(tipo_documento);

            if (esJuridico) {
                radioClienteJuridico.prop('checked', true);
            } else {
                radioClienteNatural.prop('checked', true);
            }
            alternarCamposRemitente();

            if (cod_cliente != "" && estado == 1) {
                inputCodCliente.val(cod_cliente);
                inputTelefono.val(telefono);
                inputEmail.val(email);

                if (esJuridico) {
                    inputRif.val(doc_identidad);
                    inputRazonSocial.val(razon_social);
                    selectTipoDocJuridico.val(tipo_documento);
                } else {
                    inputCedula.val(doc_identidad);
                    inputNombre.val(razon_social);
                    inputApellido.val(apellido);
                    selectTipoDocNatural.val(tipo_documento);
                }
            } else {
                const msgError = "Error: Registro inactivo";
                inputCodCliente.val(msgError);
                inputCedula.val(msgError);
                inputNombre.val(msgError);
                inputApellido.val(msgError);
                inputRif.val(msgError);
                inputRazonSocial.val(msgError);
                inputTelefono.val(msgError);
                inputEmail.val(msgError);
            }
            break;
    }
}