document.addEventListener('DOMContentLoaded', function() {
    // Seleccionamos ambos formularios
    const formParticipante = document.querySelector('#form-participante');
    const formPonente = document.querySelector('#form-ponente');

    // Asignar eventos si existen en la página actual
    if(formParticipante) {
        formParticipante.addEventListener('submit', validarFormulario);
    }
    if(formPonente) {
        formPonente.addEventListener('submit', validarFormulario);
    }
});

function validarFormulario(e) {
    const formulario = e.target;
    
    // Obtenemos los valores de los campos comunes
    const nombre = formulario.querySelector('input[name="nombre"]').value;
    const apellido = formulario.querySelector('input[name="apellido"]').value;
    const correo = formulario.querySelector('input[name="correo"]').value;
    const telefono = formulario.querySelector('input[name="telefono"]').value;

    // Expresiones Regulares (Regex)
    const regexLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const regexTelefono = /^\d{10}$/; // Valida exactamente 10 números

    // Validar campos vacíos
    if([nombre, apellido, correo, telefono].includes('')) {
        mostrarMensaje('Todos los campos son obligatorios', 'error', formulario);
        e.preventDefault(); // Detiene el envío a PHP
        return;
    }

    // Validar Nombre y Apellido (Letras)
    if(!regexLetras.test(nombre) || !regexLetras.test(apellido)) {
        mostrarMensaje('El nombre y apellido solo deben contener letras', 'error', formulario);
        e.preventDefault();
        return;
    }

    // Validar Correo
    if(!regexCorreo.test(correo)) {
        mostrarMensaje('El formato del correo no es válido', 'error', formulario);
        e.preventDefault();
        return;
    }

    // Validar Teléfono
    if(!regexTelefono.test(telefono)) {
        mostrarMensaje('El teléfono debe tener 10 dígitos numéricos', 'error', formulario);
        e.preventDefault();
        return;
    }

    // Si todo está bien, mostramos mensaje de éxito antes de que PHP procese
    mostrarMensaje('Enviando datos correctamente...', 'correcto', formulario);
}

// Tu función adaptada
function mostrarMensaje(mensaje, tipo, formulario) {
    const alertaPrevia = formulario.querySelector('.alerta');
    if(alertaPrevia) alertaPrevia.remove();

    // Cámbialo a minúscula para que coincida exactamente con p.alerta del CSS
    const alerta = document.createElement('p'); 
    alerta.textContent = mensaje;
    alerta.classList.add('alerta');
    
    if(tipo === 'error') {
        alerta.classList.add('error');
    } else {
        alerta.classList.add('correcto');
    }

    // CAMBIO AQUÍ: Insertar antes del botón en lugar de al final
    const fieldset = formulario.querySelector('fieldset');
    fieldset.appendChild(alerta);

    setTimeout(() => {
        alerta.remove();
    }, 4000);
}

// --- USO DEL DOM 1: FILTRO DINÁMICO DE TÍTULOS ---
document.addEventListener('DOMContentLoaded', function() {
    // Seleccionamos los botones de filtro y el título que queremos cambiar
    const botonesFiltro = document.querySelectorAll('.btn-filtro');
    const encabezadoPrograma = document.querySelector('.contenedor h1'); // Selecciona el "Programa del Congreso"

    if(botonesFiltro.length > 0 && encabezadoPrograma) {
        botonesFiltro.forEach(boton => {
            boton.addEventListener('click', (e) => {
                e.preventDefault(); // Evita que la página salte al inicio al dar clic en #
                
                // Obtenemos el texto del botón presionado
                const categoriaSeleccionada = e.target.textContent;
                
                // Modificamos el contenido del DOM
                encabezadoPrograma.textContent = `Explorando: ${categoriaSeleccionada}`;
                
                // Modificamos el estilo del DOM para dar feedback visual
                encabezadoPrograma.style.color = '#48bbad';
                encabezadoPrograma.style.transition = 'all 0.3s ease';
            });
        });
    }
});

// --- USO DEL DOM ADICIONAL 2: CONTADOR DINÁMICO ---
document.addEventListener('DOMContentLoaded', function() {
    const inputTelefono = document.querySelector('input[name="telefono"]');
    
    // Verificamos si estamos en una página que tenga el campo teléfono
    if(inputTelefono) {
        // 1. Creamos el elemento del DOM (un span para el contador)
        const contador = document.createElement('SPAN');
        contador.textContent = "0/10 dígitos";
        
        // 2. Estilizamos el elemento directamente desde el DOM
        contador.style.fontSize = "1.2rem";
        contador.style.marginTop = "5px";
        contador.style.display = "block";
        contador.style.color = "#ffc9c9"; // Inicia en rojo
        
        // 3. Lo insertamos en el DOM justo después del input de teléfono
        inputTelefono.insertAdjacentElement('afterend', contador);

        // 4. Escuchamos el evento 'input' para actualizar en tiempo real
        inputTelefono.addEventListener('input', (e) => {
            const valor = e.target.value;
            const longitud = valor.length;
            
            // Actualizamos el contenido de texto
            contador.textContent = `${longitud}/10 dígitos`;

            // Cambiamos el estilo dinámicamente según la longitud
            if(longitud === 10) {
                contador.style.color = "#48bbad"; // Verde cuando está completo
                contador.style.fontWeight = "bold";
            } else {
                contador.style.color = "#ffc9c9"; // Rojo si falta o sobra
                contador.style.fontWeight = "normal";
            }
        });
    }
});

// --- USO DEL DOM ADICIONAL 3: INDICADOR DE PÁGINA ACTIVA ---
document.addEventListener('DOMContentLoaded', function () {
    // 1. Obtener el nombre del archivo actual (ej: "index.html")
    const paginaActual = window.location.pathname.split("/").pop();

    // 2. Seleccionar enlaces del menú
    const enlacesNav = document.querySelectorAll('.navegacion-principal a');

    enlacesNav.forEach(enlace => {
        // 3. Obtener el href y sacar solo el nombre del archivo final
        const hrefCompleto = enlace.getAttribute('href');
        const nombreArchivoEnlace = hrefCompleto.split("/").pop();

        // 4. Comparar solo los nombres de los archivos
        // También añadimos una condición por si la página actual está vacía (index por defecto)
        if (nombreArchivoEnlace === paginaActual || (paginaActual === "" && nombreArchivoEnlace === "index.html")) {
            enlace.style.backgroundColor = '#48bbad';
            enlace.style.color = '#ffffff';
            enlace.style.borderRadius = '0.5rem';
            enlace.style.padding = '0.5rem 1rem';
            enlace.style.fontWeight = 'bold';
        }
    });
});

// --- JAVASCRIPT LIBRE: CONTADOR REGRESIVO ---
function iniciarCountdown() {
    const fechaEvento = new Date('October 15, 2026 09:00:00').getTime();

    const intervalo = setInterval(() => {
        const ahora = new Date().getTime();
        const diferencia = fechaEvento - ahora;

        // Cálculos de tiempo
        const dias = Math.floor(diferencia / (1000 * 60 * 60 * 24));
        const horas = Math.floor((diferencia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutos = Math.floor((diferencia % (1000 * 60 * 60)) / (1000 * 60));
        const segundos = Math.floor((diferencia % (1000 * 60)) / 1000);

        const elementoCountdown = document.getElementById('countdown');
        if (elementoCountdown) {
            elementoCountdown.innerHTML = `${dias}d : ${horas}h : ${minutos}m : ${segundos}s`;
        }

        // Si la fecha ya pasó
        if (diferencia < 0) {
            clearInterval(intervalo);
            if (elementoCountdown) elementoCountdown.innerHTML = "¡El Congreso ha comenzado!";
        }
    }, 1000);
}
document.addEventListener('DOMContentLoaded', iniciarCountdown);