<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>¿Cómo te sientes hoy, amor?</title>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ff1e82 0%, #00c8c8 100%);
            color: white;
            overflow: hidden;
        }

        .container {
            text-align: center;
            padding-top: 80px;
            animation: fadeIn 1.5s ease-in-out;
        }

        h1 {
            font-size: 60px;
            margin-bottom: 10px;
            text-shadow: 0px 0px 10px rgba(0,0,0,0.3);
        }

        h3 {
            font-size: 25px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn {
            padding: 15px 40px;
            background: white;
            color: #ff1e82;
            border-radius: 50px;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
            border: 3px solid white;
            cursor: pointer;
        }

        .btn:hover {
            background: transparent;
            color: white;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Corazones flotando */
        .heart {
            position: fixed;
            bottom: -10px;
            color: white;
            font-size: 20px;
            opacity: 0.7;
            animation: floatUp 6s linear infinite;
        }

        @keyframes floatUp {
            from { transform: translateY(0); opacity: 0.9; }
            to { transform: translateY(-120vh); opacity: 0; }
        }
    </style>
</head>

<body>

    <!-- Música suave -->
    <audio autoplay loop>
        <source src="musica.mp3" type="audio/mpeg">
    </audio>

    <script>
        // Crear corazones flotando
        setInterval(() => {
            let heart = document.createElement("div");
            heart.classList.add("heart");
            heart.innerHTML = "❤";
            heart.style.left = Math.random() * 100 + "vw";
            heart.style.fontSize = (20 + Math.random() * 30) + "px";
            document.body.appendChild(heart);

            setTimeout(() => heart.remove(), 6000);
        }, 500);
    </script>

    <div class="container">
        <h1>¿Cuál es tu estado de ánimo, amor?</h1>
        <h3>1 Corintios 13 — El amor es paciente...</h3>

        <div class="buttons">
            <a class="btn" href="versiculo.php?estado=triste">Triste</a>
            <a class="btn" href="versiculo.php?estado=feliz">Feliz</a>
            <a class="btn" href="versiculo.php?estado=enojado">Enojado</a>
            <a class="btn" href="versiculo.php?estado=molesto">Molesto</a>
            <a class="btn" href="versiculo.php?estado=normal">Normal</a>
            <a class="btn" href="versiculo.php?estado=melancolico">Melancólico</a>
        </div>

        <br><br>
        <a class="btn" href="diario.php">Abrir diario</a>
    </div>

</body>
</html>
