<?php 

declare(strict_types=1);

namespace MyApp\Views\templates;

use function MyApp\Core\utils\isFieldPresent;

$pageTitle = 'My App - Acerca de nosotros';
$actionSuccessful = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'success');
$actionFailed = session_status() === PHP_SESSION_ACTIVE && isFieldPresent($_SESSION, 'failure');

$pageText = <<<HTML

<p>Bienvenidos a este espacio digital creado con dedicación, curiosidad y el deseo genuino de compartir ideas que aporten valor real en el día a día. Este blog nace como un punto de encuentro para quienes disfrutan analizar cómo funcionan las cosas, explorar nuevas perspectivas y construir proyectos con criterio propio. Desde el primer borrador hasta la publicación final de cada artículo, nuestro objetivo ha sido mantener una voz cercana, honesta y clara, sin rodeos innecesarios ni promesas vacías.</p>
<br/>
<p>Vivimos en una época en la que la información abunda, pero la claridad es escasa. Muchos sitios repiten lugares comunes, copian tendencias al vapor o llenan páginas de texto superficial solo para cumplir con un algoritmo. Aquí apostamos por lo contrario: ir al fondo de los temas, explicar los procesos con sencillez y ofrecer materiales que realmente sirvan para tomar mejores decisiones, aprender algo nuevo o inspirar una conversación profunda. Nos importa más la utilidad y la precisión que el ruido momentáneo.</p>
<br/>
<h3><b>Nuestra historia y propósito</b></h3>
<br/>
<p>Todo proyecto tiene un origen, y el nuestro comenzó con una inquietud muy concreta: tener un lugar propio donde documentar aprendizajes, poner a prueba hipótesis y reunir recursos prácticos en un solo sitio. Con el paso del tiempo, lo que empezó como una bitácora personal o un experimento técnico fue tomando forma hasta convertirse en una plataforma editorial con identidad definida. Cada etapa nos ha enseñado a escuchar mejor a quienes leen, a depurar nuestro enfoque y a perfeccionar tanto la estructura de los contenidos como la experiencia de navegación.</p>
<br/>
<p>El propósito central de este blog es doble. Por un lado, queremos ofrecer guías claras, análisis bien fundamentados y reflexiones prácticas que ahorren tiempo y eviten errores comunes. Por otro, buscamos fomentar una cultura de mejora continua, donde equivocarse forme parte del aprendizaje y donde cada ajuste responda a observaciones reales y no a suposiciones. Creemos que el buen contenido no necesita adornos excesivos cuando las ideas están bien ordenadas y respaldadas por la práctica.</p>
<br/>
<h3><b>Cómo trabajamos cada publicación</b></h3>
<br/>
<p>Detrás de cada entrada publicada hay un proceso metódico que combina investigación, síntesis y revisión. No improvisamos artículos de último minuto solo por llenar el calendario. Antes de escribir, definimos cuál es la pregunta central que el lector quiere resolver, qué contexto es indispensable para entenderla y qué ejemplos concretos hacen que el concepto sea fácil de asimilar.</p>
<br/>
<ul class='ml-5'>
<li class='list-disc mb-3'>Investigación y verificación: Contrastamos datos, revisamos fuentes confiables y comprobamos que las recomendaciones o explicaciones se sostengan en la realidad práctica.</li>
<li class='list-disc mb-3'>Estructura y claridad: Organizamos las ideas con títulos claros, párrafos ágiles y un lenguaje natural en español mexicano, evitando tecnicismos gratuitos o explicándolos cuando son necesarios.</li>
<li class='list-disc'>Revisión y actualización: Repasamos cada texto con ojo crítico para eliminar redundancias, mejorar el ritmo de lectura y actualizar la información cuando el contexto cambia.</li>
</ul>
<br/>
<p>Este enfoque nos permite mantener un estándar constante. Sabemos que cada lector llega con un nivel distinto de experiencia: alguien puede estar dando sus primeros pasos en un tema, mientras que otra persona busca afinar un detalle específico o confirmar un criterio. Por eso procuramos que cada artículo sea accesible sin perder rigor, ofreciendo tanto el panorama general como los puntos clave que marcan la diferencia en la ejecución.</p>
<br/>
<h3><b>Nuestros valores editoriales</b></h3>
<br/>
<p>La confianza se construye con coherencia a lo largo del tiempo. Por ello, nuestro trabajo se rige por principios sencillos pero firmes:</p>
<br/>
<ul class='ml-5'>
<li class='list-disc mb-3'>Claridad sobre complejidad: Si algo se puede explicar de forma directa y ordenada, no hay razón para complicarlo.</li>
<li class='list-disc mb-3'>Honestidad y transparencia: Reconocemos límites, matices y casos en los que no existe una fórmula mágica válida para todos los escenarios.</li>
<li class='list-disc mb-3'>Respeto por el tiempo del lector: Valoramos la atención de quienes nos leen, así que evitamos el relleno y vamos directo a lo sustancial.</li>
<li class='list-disc'>Independencia de criterio: Priorizamos el análisis objetivo y la experiencia práctica por encima de modas pasajeras.</li>
</ul>
<br/>
<p>En el español mexicano cotidiano, decir las cosas "al chile" o "sin tanto rollo" no significa perder formalidad ni respeto; significa ser directos, claros y auténticos. Ese espíritu de cercanía y franqueza es parte del tono que buscamos imprimir en nuestras páginas: un trato cordial, profesional y humano, como una buena charla entre personas que comparten interés por hacer bien las cosas.</p>
<br/>
<h3><b>Mirando hacia adelante</b></h3>
<br/>
<p>Este blog es un proyecto vivo que crece conforme aprendemos, probamos nuevas herramientas y sumamos nuevas temáticas. A mediano y largo plazo, queremos seguir ampliando nuestro archivo de recursos, mejorar la organización de las categorías para que encontrar lo que buscas sea cuestión de segundos y consolidar una comunidad de lectores exigentes y participativos. Cada comentario, sugerencia o lectura atenta nos ayuda a detectar qué temas merecen mayor profundidad y cómo podemos hacer este espacio aún más útil.</p>
<br/>
<p>Si llegaste hasta aquí, gracias por darte una vuelta y formar parte de este recorrido. Te invitamos a explorar las distintas secciones del sitio, leer los artículos que más conecten con tus intereses actuales y regresar cada vez que necesites una referencia clara y confiable. Este espacio está hecho para acompañarte en tus proyectos, tus dudas y tus ganas de seguir construyendo algo que valga la pena.</p>

HTML;

$about = array(
    [
        'type' => 'acerca de nosotros',
        'text' => $pageText,
        'url' => 'https://plus.unsplash.com/premium_photo-1697729800872-866107ce82c4?q=80&w=2932&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D',
        'slugs' => ['fotografía', 'viajes', 'blogging']
    ]
);

?>

<!DOCTYPE html>
<html lang='es'>

<?php 

require TPL . 'elements/head.tpl.php';

?>

<body class="grid h-screen grid-rows-[auto_1fr_auto] bg-white">

<header>

<?php 

include_once TPL . 'elements/header.tpl.php';

?>

</header>

<main class="grid content-start p-6">

<?php 

if ($actionSuccessful) {
    include TPL . 'elements/alerts/successAlert.tpl.php';
    unset($_SESSION['success']);
} elseif ($actionFailed) {
    include TPL . 'elements/alerts/failureAlert.tpl.php';
    unset($_SESSION['failure']);
}

foreach($about as $textItem){
    if (!empty($textItem)) {
        include TPL . 'elements/text.tpl.php';
    }
}

?>

</main>

<footer>

<?php 

include TPL . 'elements/footer.tpl.php';

?>

</footer>
</body>
</html>