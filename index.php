<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Congreso de Tecnología 2026</title>
    <link href="../css/normalize.css" rel="stylesheet">
    <link href="../css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Krub:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <a class="usuario" href="../admin/login.html">Iniciar Sesión</a>
    <header>
        <h1 class="titulo">Congreso Internacional de <span>Tecnología 2026</span></h1>
    </header>
    <div class="nav-bg">
        <nav class="navegacion-principal">
            <a href="../index.php">Inicio</a>
            <a href="../html/programa.html">Programa</a>
            <a href="../html/ponencias.html">Ponencias</a>
            <a href="../html/memorias.html">Memoria</a>
            <a href="../html/registro.html">Registro</a>
        </nav>
    </div>
    
    <section class="hero">
        <div class="contenido-hero">
            <h2>Portal del Congreso 2026</h2> 
            
            <div class="info-congreso">
                <p>15 al 18 de Octubre, 2026</p>
                <p>Sede: Centro de Convenciones, Torreón</p>
            </div>

            <div class="ubicacion">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-map-pin" viewBox="0 0 24 24" stroke-width="1.5" stroke="#FFC107" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z"/>
                    <circle cx="12" cy="11" r="3" />
                    <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 0 1 -2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0z" />
                </svg>
            </div>
            
            <a class="boton" href="../html/registro.html">Registrarse / Pagar</a>
            
            <div class="paypal-container">
                <img src="https://www.paypalobjects.com/webstatic/mktg/logo/AM_mc_vs_dc_ae.jpg" alt="Métodos de pago PayPal">
            </div>
        </div> 
    </section>

    <div class="contenedor" style="margin-top: 3rem; margin-bottom: 1rem;">
        <div class="countdown-container" style="background-color: #1e1e1e; padding: 2rem; border-radius: 1rem; text-align: center; border: 2px solid var(--Primario, #FFC107);">
            <h3 style="font-size: 1.6rem; color: #ffffff; margin-bottom: 1rem; text-transform: uppercase; font-family: 'Krub', sans-serif; font-weight: 700; letter-spacing: 1px;">El gran evento inicia en:</h3>
            <div id="countdown" style="font-size: 2.8rem; font-weight: bold; color: var(--Primario, #FFC107); font-family: 'Krub', sans-serif; letter-spacing: 2px;"></div>
        </div>
    </div>

    <main class="info">
        <h2 class="subtitulo">Bienvenidos al evento</h2>
        <p class="Desc">Nos llena de orgullo darles la bienvenida a esta edición del congreso en el corazón de La Laguna. Torreón, una ciudad que se ha consolidado como un polo de innovación y desarrollo, abre sus puertas para recibir a las mentes más brillantes en el sector tecnológico. Durante estos días, exploraremos las tendencias que están transformando la eficiencia bancaria, la ciberseguridad y la infraestructura digital. Los invitamos a conectar, aprender y ser parte de esta experiencia única que impulsa el futuro tecnológico desde nuestra región hacia el mundo.</p>
    </main>

    <footer class="footer">
        <p>Todos los derechos reservados. Congreso de Tecnología 2026</p>
    </footer>

    <script>
        function iniciarCountdown() {
            const fechaEvento = new Date('October 15, 2026 09:00:00').getTime();

            const intervalo = setInterval(() => {
                const ahora = new Date().getTime();
                const diferencia = fechaEvento - ahora;

                const dias = Math.floor(diferencia / (1000 * 60 * 60 * 24));
                const horas = Math.floor((diferencia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutos = Math.floor((diferencia % (1000 * 60 * 60)) / (1000 * 60));
                const segundos = Math.floor((diferencia % (1000 * 60)) / 1000);

                const elementoCountdown = document.getElementById('countdown');
                if (elementoCountdown) {
                    elementoCountdown.innerHTML = `${dias}d : ${horas}h : ${minutos}m : ${segundos}s`;
                }

                if (diferencia < 0) {
                    clearInterval(intervalo);
                    if (elementoCountdown) {
                        elementoCountdown.innerHTML = "¡El Congreso ha comenzado!";
                        elementoCountdown.style.color = "#48bbad";
                    }
                }
            }, 1000);
        }
        document.addEventListener('DOMContentLoaded', iniciarCountdown);
    </script>

    <script src="../js/validaciones.js"></script>
</body>
</html>