<?php
$estado = $_GET['estado'] ?? 'normal';

$versiculos = [

    'triste' => [
        'Salmos 34:18 — “El Señor está cerca de los quebrantados de corazón.”  
        Amor, este versículo te recuerda que Dios no se aleja cuando te sientes triste. Al contrario, Él se acerca más. Y así como Él te abraza, yo también estoy aquí para sostener tu corazón cuando se sienta pesado. No estás sola, ni por un segundo.',
        
        'Juan 14:27 — “Mi paz les dejo, mi paz les doy.”  
        Jesús te ofrece una paz que no depende de cómo te fue en el día. Amor, cuando tu alma tiemble, que estas palabras te llenen: Él mismo te deja Su paz, la que calma, la que sana, la que te envuelve.',
        
        'Salmos 147:3 — “Él sana a los quebrantados de corazón.”  
        Dios conoce cada pedacito de tu dolor. Y así como Él sana, yo te cuido, te acompaño y te abrazo en silencio cuando lo necesitas. No hay herida que Él no pueda restaurar.',
        
        'Isaías 41:10 — “No temas, yo estoy contigo.”  
        Cuando sientas que la tristeza te vence, recuerda que Dios te toma de la mano. Y yo también. No estás sola, mi niña. Tienes a un Dios fuerte… y a mí, que te amo con el corazón completo.',
        
        'Mateo 5:4 — “Bienaventurados los que lloran, porque ellos recibirán consolación.”  
        Tus lágrimas no son inútiles, mi amor. Dios las ve, las honra y te promete consuelo. Yo quiero ser parte de ese consuelo, quiero ser hombro, abrazo y descanso para ti.'
    ],

    'feliz' => [
        'Filipenses 4:4 — “Regocíjense siempre en el Señor.”  
        Mi amor, cuando estés feliz, Dios celebra contigo. Él se alegra al verte sonreír. Yo también, porque tu felicidad ilumina hasta mis días más normales.',
        
        'Salmos 100:1 — “Cantad alegres al Señor.”  
        Tu alegría es música para Dios. Y para mí también. Eres una luz hermosa cuando estás contenta; brillas sin darte cuenta.',
        
        'Salmos 118:24 — “Este es el día que hizo el Señor.”  
        Mi niña, cuando tu corazón está feliz, este versículo cobra vida. Dios creó este día pensando en ti, en tu sonrisa y en lo hermoso que es verte disfrutar.',
        
        '1 Tesalonicenses 5:16 — “Estad siempre gozosos.”  
        Que esta felicidad sea solo el comienzo. Quiero que sepas que cuando tú estás feliz, mi corazón también descansa y se llena de paz.',
        
        'Salmos 32:11 — “Alegraos en Jehová y gozaos.”  
        Disfruta este momento, amor. Dios te lo regaló. Y yo disfruto cada parte de ti cuando te veo contenta.'
    ],

    'enojado' => [
        'Efesios 4:26 — “Airaos, pero no pequéis.”  
        Mi amor, está bien sentir enojo. Dios no te juzga por eso. Él solo te invita a no dejar que ese enojo te dañe. Yo estoy aquí para escucharte, no para pelear contigo.',
        
        'Proverbios 15:1 — “La blanda respuesta quita la ira.”  
        A veces una palabra suave cambia todo. Yo quiero ser esa suavidad para ti, incluso cuando estés molesta o herida.',
        
        'Colosenses 3:13 — “Soportaos y perdonaos unos a otros.”  
        Amor, incluso en medio del enojo, Dios nos recuerda que el amor real sabe tener paciencia. Y yo quiero amarte con paciencia siempre.',
        
        'Proverbios 16:32 — “Mejor es el que domina su espíritu.”  
        Eres fuerte, más de lo que crees. Este enojo pasará, y te prometo estar contigo mientras se calma tu corazón.',
        
        'Santiago 1:19 — “Tardo para airarse.”  
        Está bien sentir lo que sientes. Yo te acompaño en tu proceso, sin presionarte, sin juzgarte. Te amo en todas tus emociones.'
    ],

    'molesto' => [
        'Proverbios 14:29 — “El que tarda en airarse es grande de entendimiento.”  
        Mi amor, cuando te sientes molesta, Dios te mira con comprensión. Yo también quiero entenderte y darte tu espacio y tu paz.',
        
        'Salmos 37:8 — “Deja la ira, abandona el enojo.”  
        Dios te invita a soltar lo que te duele. No para obligarte, sino para darte descanso. Yo estoy aquí para darte calma cuando quieras hablar.',
        
        'Romanos 12:21 — “Vence el mal con el bien.”  
        Eres más fuerte que cualquier molestia. Tienes un corazón noble, amor. Dios lo sabe y yo también.',
        
        '1 Pedro 5:7 — “Echad toda ansiedad sobre Él.”  
        Suelta ese peso en Dios, mi niña. Él te sostiene. Y mientras tanto, yo te abrazo aunque estés molesta.',
        
        'Proverbios 3:5 — “Confía en el Señor de todo corazón.”  
        Aunque algo te haya irritado hoy, recuerda que Dios siempre tiene control. Confía, amor. Estoy contigo.'
    ],

    'normal' => [
        'Salmos 118:24 — “Este es el día que hizo el Señor.”  
        Amor, incluso en los días normales, Dios está aquí. No todo tiene que ser perfecto para ser hermoso. A tu lado, lo cotidiano se vuelve especial.',
        
        'Proverbios 3:6 — “Él enderezará tus veredas.”  
        En un día tranquilo, recuerda que Dios está guiando tu camino. Yo quiero caminarlo contigo.',
        
        'Salmos 121:8 — “Jehová guardará tu salida y tu entrada.”  
        Hoy puede ser un día simple, pero Dios te protege en cada paso. Y yo te pienso y te cuido a mi manera.',
        
        'Salmos 91:11 — “A sus ángeles mandará acerca de ti.”  
        Aun cuando no lo notas, Dios te rodea con protección. Yo pido siempre que te cuide.',
        
        'Jeremías 29:11 — “Yo sé los planes que tengo para ti.”  
        Tus días normales también forman parte del bello plan de Dios para tu vida. Me siento afortunado de ser parte de ese plan.'
    ],

    'melancolico' => [
        'Salmos 42:11 — “Espera en Dios.”  
        Amor, cuando tu corazón se sienta vacío, Dios te invita a esperar en Él. Yo espero contigo, te sostengo y te acompaño.',
        
        'Salmos 23:4 — “Tú estarás conmigo.”  
        En tu melancolía, Dios camina a tu lado. Y yo quiero caminar contigo, incluso en silencio.',
        
        'Mateo 11:28 — “Venid a mí los cansados y cargados.”  
        Mi niña, cuando tu alma esté pesada, Dios te recibe sin condiciones. Yo también te recibo así, sin exigirte nada.',
        
        'Isaías 40:31 — “Los que esperan en el Señor levantarán alas.”  
        Aunque hoy te sientas baja, Dios promete fuerzas nuevas. Yo estaré contigo hasta que vueles de nuevo.',
        
        'Juan 16:22 — “Nadie les quitará su gozo.”  
        Tu melancolía no define tu final. Dios tiene un gozo reservado para ti que nadie puede robarte. Yo estaré aquí para recordártelo.'
    ],

];

$lista = $versiculos[$estado];
$versiculo = $lista[array_rand($lista)];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Versículo para ti, amor</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #00c8c8 0%, #ff1e82 100%);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }

        .card {
            background: rgba(255,255,255,0.15);
            padding: 50px;
            border-radius: 25px;
            width: 60%;
            backdrop-filter: blur(6px);
            animation: fadeUp 1.4s ease-out;
        }

        h2 { font-size: 35px; }
        p { font-size: 26px; margin-top: 30px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }

        a {
            color: white; 
            margin-top: 30px;
            display: inline-block;
            font-size: 20px;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Mi amor, estás: <b><?= ucfirst($estado) ?></b></h2>
        <p><?= $versiculo ?></p>
        <a href="index.php">Volver</a>
    </div>
</body>
</html>
