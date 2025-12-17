<?php
$title = 'Unibot - Asistente Virtual';
$css = ['css/style.css'];
include __DIR__ . '/../layouts/header.php';
?>

<header>
    <p class="logo">UNIBOT</p>
    <nav class="navegacion">
        <a href="/Unibot_test/login.php" class="boton-autorizacion">Iniciar sesión / registrarse</a>
    </nav>
</header>

<div class="contenido-principal">
    <div class="seccion-titulo">
        <div class="contenedor-escritura">
            <span class="texto-escritura"></span>
        </div>
        <h1>Obtén respuestas. resuelve tus dudas. Sé más productivo.</h1>
        <p>Tu asistente virtual para la vida universitaria.</p>
        <a href="/Unibot_test/login.php" class="boton-accion">Empezar ahora</a>
    </div>
</div>

<section class="contenedor-filas">
    <div class="contenedor-desplazamiento fila-derecha">
        <div class="pista-desplazamiento">
            <span>¿Hay WiFi en la universidad?</span>
            <span>¿Dónde puedo hacer impresiones?</span>
            <span>¿Qué carreras ofrecen?</span>
            <span>¿Tienen clases en línea?</span>
            <span>¿A que hora abren la universidad?</span>
            <span>¿Hay WiFi en la universidad?</span>
            <span>¿Dónde puedo hacer impresiones?</span>
            <span>¿Qué carreras ofrecen?</span>
            <span>¿Tienen clases en línea?</span>
            <span>¿A que hora abren la universidad?</span>
        </div>
    </div>

    <div class="contenedor-desplazamiento fila-izquierda">
        <div class="pista-desplazamiento">
            <span>¿Cómo accedo al portal estudiantil?</span>
            <span>¿Cómo recupero mi contraseña?</span>
            <span>¿Puedo adelantar materias?</span>
            <span>¿Cuándo son las inscripciones?</span>
            <span>¿Cuántas materias puedo inscribir?</span>
            <span>¿Cómo accedo al portal estudiantil?</span>
            <span>¿Cómo recupero mi contraseña?</span>
            <span>¿Puedo adelantar materias?</span>
            <span>¿Cuándo son las inscripciones?</span>
            <span>¿Cuántas materias puedo inscribir?</span>
        </div>
    </div>

    <div class="contenedor-desplazamiento fila-derecha">
        <div class="pista-desplazamiento">
            <span>¿Dónde puedo pagar mi colegiatura?</span>
            <span>¿Cómo solicito una beca?</span>
            <span>¿Hay descuentos por pronto pago?</span>
            <span>¿Puedo pagar en parcialidades?</span>
            <span>¿Tienen cursos de idiomas?</span>
            <span>¿Dónde puedo pagar mi colegiatura?</span>
            <span>¿Cómo solicito una beca?</span>
            <span>¿Hay descuentos por pronto pago?</span>
            <span>¿Puedo pagar en parcialidades?</span>
            <span>¿Tienen cursos de idiomas?</span>
        </div>
    </div>
</section>
<section class="seccion-versiones">
    <div class="contenedor-titulado">
        <h2>Un asistente, múltiples soluciones</h2>
    </div>
    
    <div class="cuadricula-versiones-dos-filas">
        <div class="tarjeta-version">
            <div class="icono-contenedor">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
            <div class="info-version">
                <h3>Tu compañero académico</h3>
                <p>Respuestas rápidas para tu vida universitaria</p>
            </div>
        </div>

        <div class="tarjeta-version">
            <div class="icono-contenedor">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <div class="info-version">
                <h3>Asistencia</h3>
                <p>Acceso rápido a información y procesos académicos</p>
            </div>
        </div>

        <div class="tarjeta-version">
            <div class="icono-contenedor">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            </div>
            <div class="info-version">
                <h3>Gestión</h3>
                <p>Apoyo claro para la organización académica</p>
            </div>
        </div>

        <div class="tarjeta-version">
            <div class="icono-contenedor">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </div>
            <div class="info-version">
                <h3>Control y eficiencia</h3>
                <p>Herramienta estratégica para la gestión institucional</p>
            </div>
        </div>
    </div>
</section>
<footer>
     2025 UNIBOT - Tu Asistente Virtual
</footer>

<script>
const elementoTexto = document.querySelector('.texto-escritura');
const frases = ["UNIBOT", "Asistente Virtual"];
let indiceFrase = 0;
let indiceCaracter = 0;
let estaBorrando = false;

function escribir() {
    const fraseActual = frases[indiceFrase];
    if (estaBorrando) {
        elementoTexto.textContent = fraseActual.substring(0, indiceCaracter - 1);
        indiceCaracter--;
    } else {
        elementoTexto.textContent = fraseActual.substring(0, indiceCaracter + 1);
        indiceCaracter++;
    }

    let velocidad = estaBorrando ? 100 : 200;
    if (!estaBorrando && indiceCaracter === fraseActual.length) {
        estaBorrando = true;
        velocidad = 2000;
    } else if (estaBorrando && indiceCaracter === 0) {
        estaBorrando = false;
        indiceFrase = (indiceFrase + 1) % frases.length;
        velocidad = 500;
    }
    setTimeout(escribir, velocidad);
}
document.addEventListener('DOMContentLoaded', escribir);
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>