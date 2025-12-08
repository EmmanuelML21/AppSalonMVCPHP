let paso = 1;
const pasoInicial = 1;
const pasoFinal = 3;

const cita = {
    id: '',
    nombre: '',
    fecha: '',
    hora: '',
    servicios: []
}

document.addEventListener('DOMContentLoaded', function () {
    iniciarApp();
});

function iniciarApp() {
    mostarSeccion(); //muestra y oculta la seccion
    tabs();//cambia la funcion cuando se presiones los tabs
    botonesPaginador();//agrega o quita los cotones del paginador
    paginaSiguinete();
    paginaAnterior();
    //API
    consultarAPI();//CONSULTA LA API EN BACKEND DE PHP
    //leer datos
    idCliente();
    nombreCliente();//obtenr el nombre del cliente
    seleccionarFecha();//Obtener la fecha y guardar en el objeto
    seleccionarHora();//Obtener la hora y guardar en el objeto
    //resumen de la cita
    mostrarResumen();//muestra el resumen de la cita
}

function mostarSeccion() {
    //ocultar la seccion que tenga la clase mostrar
    const seccionAnterior = document.querySelector('.mostrar');
    if (seccionAnterior) {
        seccionAnterior.classList.remove('mostrar');
    }
    //selccionar la seccion con el paso
    const pasoSelector = `#paso-${paso}`;
    const seccion = document.querySelector(pasoSelector);
    seccion.classList.add('mostrar');
    //quitar la clase anterior 
    const tabAnterior = document.querySelector('.actual');
    if (tabAnterior) {
        tabAnterior.classList.remove('actual');
    }
    //resalta el atb actual
    const tab = document.querySelector(`[data-paso="${paso}"]`);
    tab.classList.add('actual');
}

function tabs() {
    const botones = document.querySelectorAll('.tabs button');
    //para añadir addEventListener usar un for each para separa cado boton del arreglo
    botones.forEach(boton => {
        //que cado uno tenga en addeventlistener y pase el evento para ver que nombre tiene cada botn
        boton.addEventListener('click', function (e) {
            paso = parseInt(e.target.dataset.paso);
            mostarSeccion();//muestre la seccion segun cambiemos de seccion
            botonesPaginador();//para vez que cambiemos de seccion se oculten o muestren
        })
    })
}

function botonesPaginador() {
    const paginaAnterior = document.querySelector('#anterior');
    const paginaSiguinete = document.querySelector('#siguiente');

    if (paso === 1) {
        paginaAnterior.classList.add('ocultar');
        paginaSiguinete.classList.remove('ocultar');
    } else if (paso === 3) {
        paginaAnterior.classList.remove('ocultar');
        paginaSiguinete.classList.add('ocultar');
        mostrarResumen();
    } else {
        paginaSiguinete.classList.remove('ocultar');
        paginaAnterior.classList.remove('ocultar');
    }
    mostarSeccion();//para que muestre la seccion cada que damos clic en un boton del paginador

}
function paginaAnterior() {
    const paginaAnterior = document.querySelector('#anterior');
    paginaAnterior.addEventListener('click', function () {
        if (paso <= pasoInicial) return;//para que no retroseda mas de la oagina 1
        paso--;
        botonesPaginador();//para que oculte o muestre ciertos botones
    });
}
function paginaSiguinete() {
    const paginaSiguinete = document.querySelector('#siguiente');
    paginaSiguinete.addEventListener('click', function () {
        if (paso >= pasoFinal) return;//para que no pueda ir mas alla de 3 paginas
        paso++;
        botonesPaginador();//para que oculte o muestre ciertos botones
    });
}
async function consultarAPI() {
    try {
        //la url de nuestra API
        const url = `${location.origin}/api/servicios`;
        //fech para ver si estuvo bien
        const resultado = await fetch(url);
        //traer lso servicios del json
        const servicios = await resultado.json();
        //mostrar los ervicios en pantalla
        mostrarServicios(servicios);
    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "ERROR",
            text: "Hubo unn error al guardar",
        });
    }
}

function mostrarServicios(servicios) {
    servicios.forEach(servicio => {
        //se aplica destruction
        const { id, nombre, precio } = servicio;
        //crear un elemnto para nombre
        const nombreServico = document.createElement('p');
        nombreServico.classList.add('nombre-servicio');
        nombreServico.textContent = nombre;
        //crear un elemnto para precio
        const precioServico = document.createElement('p');
        precioServico.classList.add('precio-servicio');
        precioServico.textContent = `$${precio}`;
        //CONTENEDOR DONDE VA INR LOS PARRAFOS
        const servicioDiv = document.createElement('DIV');
        servicioDiv.classList.add('servicio');
        servicioDiv.dataset.idServicio = id;
        //cada que de clic atravez de un call back selecciona el servicio donde damos click
        servicioDiv.onclick = function () {
            seleccionarServicio(servicio);
        };
        //que sena hijo del div
        servicioDiv.appendChild(nombreServico);
        servicioDiv.appendChild(precioServico);
        //que se muestren en pantalla
        document.querySelector('#servicios').appendChild(servicioDiv);
    })
}
function seleccionarServicio(servicio) {
    //extraemops el id de servicio
    const { id } = servicio;
    //extraemos el arreglo de servicios
    const { servicios } = cita;
    //Identificar al elemto que se da clic
    const Divservicio = document.querySelector(`[data-id-servicio="${id}"]`)
    //comprobar si un servico ya fue agragado
    if (servicios.some(agregado => agregado.id === id)) {//some recorre un arreglo y si encuentra un id el obejto parecido al que esta servicio
        //eliminar con filter de nuestro areglo en caso de que exista
        cita.servicios = servicios.filter(agregado => agregado.id !== id);
        //quitar clase
        Divservicio.classList.remove('seleccionado');
    } else {
        //creamos una copia del arreglo del servicos y le agregamos el nuevo servicio
        cita.servicios = [...servicios, servicio];//reescribir el arreglo
        Divservicio.classList.add('seleccionado');
    }
}
function idCliente() {
    const id = document.querySelector('#id').value;
    cita.id = id;
}
function nombreCliente() {
    const nombre = document.querySelector('#nombre').value;
    cita.nombre = nombre;
}
function seleccionarFecha() {
    //selecionar le campo fecha
    const inputFecha = document.querySelector('#fecha');
    //qu escuche cuando cambien la fecha
    inputFecha.addEventListener('input', function (e) {
        //ver no seleccione sabado y domingo
        const dia = new Date(e.target.value).getUTCDay();
        //dias festivos
        const day = new Date(e.target.value).getUTCDate();
        const month = new Date(e.target.value).getUTCMonth() + 1;//para que lea los 12 meses
        //para evitar seleccionar fechas pasadas
        const fechaSeleccionada = new Date(e.target.value).getUTCDate();
        const hoy = new Date().getUTCDate();
        //validar que no se fecha anterior
        if (fechaSeleccionada < hoy) {
            e.target.value = '';
            mostarAlerta('No se pueden seleccionar fechas pasadas', 'error', '.fromulario');
            return;
        }
        //que no haga la cita el mero dia
        if (fechaSeleccionada === hoy) {
            e.target.value = '';
            mostarAlerta('Debes anticipar tu cita con un dia de antelacion', 'error', '.fromulario');
            return;
        }
        //cheque no se sabado y domingo
        if ([6, 0].includes(dia)) {
            e.target.value = '';
            mostarAlerta('fines de semana no se labura', 'error', '.fromulario');
            return;
        }
        //no selecciona dias festivos (son de mexico,puebla)
        if ((1 === day & 1 === month) || (day === 2 & month === 2) || (day === 5 & month === 2)
            || (day === 21 & month === 3) || (day === 5 & month === 5) || (day === 16 & month === 9)
            || (day === 18 & month === 11) || (day === 20 & month === 11) || (25 === day & 12 === month)) {
            e.target.value = '';
            mostarAlerta('Dias festivos no se labura', 'error', '.fromulario');
            return;
        }
        cita.fecha = e.target.value;
    });
}
function seleccionarHora() {
    //seleccionar fecha hora
    const inputhora = document.querySelector('#hora');
    //evento para cuando carge dia
    inputhora.addEventListener('input', function (e) {
        //leer valor de la hora
        const horaCita = e.target.value;
        //slipt para separar hora en unrreglo y se pone [0] para solo leer la hora
        const hora = horaCita.split(':')[0];
        //ponemos a que hora abre y cierra el salon
        if (hora < 9 || hora >= 20) {
            e.target.value = '';
            mostarAlerta('solo laburamos de 9:00 - 20:00', 'error', '.fromulario');
        } else {
            cita.hora = e.target.value;
        }
    });
}
function mostrarResumen() {
    const resumen = document.querySelector('.contendio-resumen');
    //limpiar el contendiod de Resumen
    while (resumen.firstChild) {
        resumen.removeChild(resumen.firstChild);
    }
    if (Object.values(cita).includes('') && cita.servicios.length === 0) {
        mostarAlerta('Faltan datos en cita y servicios', 'error', '.contendio-resumen', false);
        return;
    }
    //validamos que nuestro arreglo servicos no este vacio
    if (cita.servicios.length === 0) {
        mostarAlerta('No selecciono ningun servicio', 'error', '.contendio-resumen', false);
        return;
    }
    //validamos que este completo nuestro objeto cita el includes valida que no exitan string vacios
    if (Object.values(cita).includes('')) {
        mostarAlerta('Faltan datos en la cita', 'error', '.contendio-resumen', false);
        return;
    }
    //formatear el dic resumen
    const { nombre, fecha, hora, servicios } = cita;
    //hedar para resumen
    const headingServicos = document.createElement('H3');
    headingServicos.textContent = 'Resumen de servicos';
    resumen.appendChild(headingServicos);
    //MOSTRAR SERVICIOS
    servicios.forEach(servicio => {
        //extrar precio id y nombre del servicio
        const { id, nombre, precio } = servicio;
        //crear un div para poner los servicios con su clase
        const contenedorServicio = document.createElement('DIV');
        contenedorServicio.classList.add('contenedor-servicio')
        //mostra el mobre del servicio
        const textoServicio = document.createElement('P');
        textoServicio.textContent = nombre;
        //mostrar precio del servicos
        const precioServicio = document.createElement('P');
        precioServicio.innerHTML = `<span>Precio:</span> $${precio}`;
        //que se metan al contenedor-servicio
        contenedorServicio.appendChild(textoServicio);
        contenedorServicio.appendChild(precioServicio);
        //que se muestren en el resumen
        resumen.appendChild(contenedorServicio);
    });
    //hedar para informacion de lacita
    const headingCita = document.createElement('H3');
    headingCita.textContent = 'Resumen de la cita';
    resumen.appendChild(headingCita);
    //crear el HTML para ver la nombre
    const nombreCliente = document.createElement('P');
    nombreCliente.innerHTML = `<span>Nombre: </span> ${nombre}`;
    //formatera la fecha
    const fechaObj = new Date(fecha);
    const mes = fechaObj.getMonth();
    const dia = fechaObj.getDate() + 2;
    const year = fechaObj.getFullYear();
    //crear un obejto fecha
    const fechaUTC = new Date(Date.UTC(year, mes, dia));
    //mostrar fecha norma en MX
    const opcciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };//para que ma uestre en texto ej.lunes 10 de novimebre de 2025
    const fechaFormateadaMX = fechaUTC.toLocaleDateString('es-MX', opcciones);
    //crear el HTML para ver la fecha
    const fechaCita = document.createElement('P');
    fechaCita.innerHTML = `<span>Fecha: </span> ${fechaFormateadaMX}`;
    //crear el HTML para ver la hora
    const horaCita = document.createElement('P');
    horaCita.innerHTML = `<span>hora: </span> ${hora} hr.`;
    //Boton para crear una cita
    const botonReservar = document.createElement('BUTTON');
    botonReservar.classList.add('boton');
    botonReservar.textContent = 'Reservar cita';
    botonReservar.onclick = resevarCita;
    //se lo al div de resumen
    resumen.appendChild(nombreCliente);
    resumen.appendChild(fechaCita);
    resumen.appendChild(horaCita);
    resumen.appendChild(botonReservar);


}
async function resevarCita() {
    //extrar datos de la cita(id del usuario)
    const { id, fecha, hora, servicios } = cita;
    //guardmos el id de los servicios
    const idServicios = servicios.map(servicio => servicio.id);

    const datos = new FormData();
    //que guarde los datos en cita
    datos.append('fecha', fecha);
    datos.append('hora', hora);
    datos.append('usuarioId', id);
    datos.append('servicios', idServicios);
    //Petecion hacia la API
    try {
        const url = `${location.origin}/api/citas`;
        //conectamos con la api
        const respuesta = await fetch(url, {
            method: 'POST',
            body: datos
        });
        //esperamos respuesta de la API
        const resultado = await respuesta.json();
        //en caso de salga bien muestre una lerta
        if (resultado.resultado) {
            //la alerta es de sweet alert
            Swal.fire({
                icon: "success",
                title: "Cita Creada",
                text: "Tu cita fue creada de forma exitosa"
            }).then(() => {
                setTimeout(() => {
                    window.location.reload();
                }, 100);
            })
        }
    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "ERROR",
            text: "Hubo unn error al guardar",
        });
    }
    //console.log([...datos]);//para ver que mandamos al servidor

}
function mostarAlerta(mensaje, tipo, elemento, desaparece = true) {
    //para evitar spawn de alertar
    const alertaPrevia = document.querySelector('.alerta');
    if (alertaPrevia) {
        alertaPrevia.remove(); //elimar alerta previa
    }
    //creamos la alerta
    const alerta = document.createElement('DIV');
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    alerta.classList.add(tipo);
    //para que se muestre arriba del formulario
    const referencia = document.querySelector(elemento);
    referencia.appendChild(alerta);

    if (desaparece) {
        //remover la alerta despues de 2seg.
        setTimeout(() => {
            alerta.remove();
        }, 2500);
    }

}
