<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>HAGO Democracia - Hub Central</title>
    <link rel="stylesheet" href="assets/css/Democracia1.css">
    <style>
        body {
            background: #0f172a;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .bg-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 100%);
        }

        .glow-sphere {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: move 20s infinite alternate;
        }

        .sphere-1 {
            width: 400px;
            height: 400px;
            background: #4f46e5;
            top: -100px;
            left: -100px;
        }

        .sphere-2 {
            width: 300px;
            height: 300px;
            background: #f59e0b;
            bottom: -50px;
            right: -50px;
            animation-delay: -5s;
        }

        .sphere-3 {
            width: 250px;
            height: 250px;
            background: #10b981;
            top: 40%;
            right: 20%;
            animation-delay: -10s;
        }

        @keyframes move {
            from {
                transform: translate(0, 0) scale(1);
            }

            to {
                transform: translate(100px, 100px) scale(1.2);
            }
        }

        .hero-section {
            text-align: center;
            padding: 2rem 1rem;
            animation: fadeIn 1s ease-out;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
        }

        .hero-logo {
            max-height: 160px;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 0 30px rgba(79, 70, 229, 0.4));
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        h1 {
            color: white;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            font-size: 3.5rem;
            margin-bottom: 0.5rem;
        }

        .hero-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.25rem;
            max-width: 600px;
            margin: 0 auto 3rem;
        }

        .hub-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1100px;
            margin: 0 auto;
            perspective: 1000px;
        }

        .hub-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 3rem 2rem;
            border-radius: 32px;
            text-decoration: none;
            color: white;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .hub-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .hub-card:hover {
            transform: translateY(-15px) rotateX(5deg);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        }

        .hub-card:hover::before {
            opacity: 1;
        }

        .hub-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            transition: transform 0.5s;
        }

        .hub-card:hover .hub-icon-wrapper {
            transform: scale(1.1) rotate(10deg);
        }

        /* Card Themes */
        .card-vote .hub-icon-wrapper {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.4);
        }

        .card-support .hub-icon-wrapper {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.4);
        }

        .card-admin .hub-icon-wrapper {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.4);
        }

        .hub-card h3 {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: white;
        }

        .hub-card p {
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
        }

        /* Enhanced Large Countdown */
        .countdown-mini-wrapper {
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 3rem 6rem;
            border-radius: 80px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            display: inline-flex;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        }

        .t-seg {
            text-align: center;
            min-width: 110px;
            position: relative;
            z-index: 1;
        }

        .t-seg span {
            display: block;
            font-size: 3.5rem;
            font-weight: 900;
            color: #6366f1;
            letter-spacing: -2px;
            line-height: 1;
        }

        .t-seg label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 2px;
            margin-top: 0.5rem;
            display: block;
        }

        .t-sep {
            color: rgba(255, 255, 255, 0.15);
            font-weight: 900;
            font-size: 3rem;
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }

            .hub-container {
                gap: 1rem;
            }

            .countdown-mini-wrapper {
                padding: 1.5rem 2rem;
                gap: 1rem;
                border-radius: 40px;
            }

            .t-seg {
                min-width: 60px;
            }

            .t-seg span {
                font-size: 1.8rem;
            }

            .t-seg label {
                font-size: 0.6rem;
                letter-spacing: 1px;
            }

            .t-sep {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="bg-glow">
        <div class="glow-sphere sphere-1"></div>
        <div class="glow-sphere sphere-2"></div>
        <div class="glow-sphere sphere-3"></div>
    </div>

    <header>
        <nav>
            <ul>
                <li><a href="HAGO_Democracia.php" class="active">Inicio</a></li>
                <li><a href="admin/Acceso_Resultados.php">Admin</a></li>
                <li><a href="soporte/Acceso_Soporte.php">Soporte</a></li>
            </ul>
        </nav>
    </header>

    <div id="contenedor">
        <section class="hero-section" style="position: relative;">
            <!-- Floating Votar Ahora Card (Top Right) -->
            <div style="position: absolute; top: 2rem; right: 2rem; z-index: 20;">
                <a href="votacion/HAGO_Democracia2.php" class="hub-card card-vote"
                    style="width: 220px; padding: 1.2rem; display: block; box-shadow: 0 20px 40px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(15px); text-decoration: none; border-radius: 24px;">
                    <div class="hub-icon-wrapper" style="width: 45px; height: 45px; font-size: 1.3rem; margin: 0 auto;">
                        🗳️</div>
                    <h3 style="font-size: 1.1rem; margin: 0.8rem 0 0.3rem; color: white;">Votar Ahora</h3>
                    <p style="font-size: 0.75rem; color: rgba(255,255,255,0.6); line-height: 1.3; margin: 0;">Participa
                        en la elección de tus representantes de forma segura.</p>
                </a>
            </div>

            <img src="assets/imagenes/HAG2.png" class="hero-logo" alt="Logo">
            <h1>HAGO Democracia</h1>
            <p class="hero-subtitle">El portal oficial de participación democrática estudiantil para la Institución
                Educativa Héctor Abad Gómez.</p>

            <?php
            ini_set('date.timezone', 'America/Bogota');
            $dia = (int) date("d");
            $mes = (int) date("m");
            $hora = (int) date("H");

            $inicio_dia = 13;
            $inicio_mes = 3;
            $inicio_hora = 8;
            $targetDate = "2026-" . str_pad($inicio_mes, 2, "0", STR_PAD_LEFT) . "-" . str_pad($inicio_dia, 2, "0", STR_PAD_LEFT) . "T" . str_pad($inicio_hora, 2, "0", STR_PAD_LEFT) . ":00:00";

            $isBefore = false;
            if ($mes < $inicio_mes || ($mes == $inicio_mes && $dia < $inicio_dia) || ($mes == $inicio_mes && $dia == $inicio_dia && $hora < $inicio_hora)) {
                $isBefore = true;
            }

            if ($isBefore) {
                echo "
                <!-- Conditional Start Message -->
                <div style='margin-top: 2rem; animation: slideDown 0.8s ease-out;'>
                    <div style='background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); padding: 1.2rem 2.5rem; border-radius: 20px; backdrop-filter: blur(10px); display: inline-flex; align-items: center; gap: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2);'>
                        <span style='font-size: 1.5rem;'>📢</span>
                        <p style='margin: 0; font-weight: 700; color: #e0e7ff; font-size: 1.1rem; letter-spacing: 0.5px;'>
                            No han iniciado las votaciones, inician <span style='color: #f59e0b;'>viernes 13 de marzo a las 08:00 am</span>
                        </p>
                    </div>
                </div>

                <div class='countdown-mini' id='timer' data-target='$targetDate' style='margin: 1.5rem 0 3rem; animation: fadeIn 1s ease-out; position: relative;'>
                    <div class='countdown-mini-wrapper'>
                        <!-- Background Image behind segments -->
                        <div style='position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url(\"assets/imagenes/Imagen6.png\") no-repeat center center; background-size: cover; opacity: 0.22; z-index: 0; pointer-events: none;'></div>
                        <div class='t-seg'><span id='days'>00</span><label>Días</label></div>
                        <div class='t-sep'>:</div>
                        <div class='t-seg'><span id='hours'>00</span><label>Horas</label></div>
                        <div class='t-sep'>:</div>
                        <div class='t-seg'><span id='minutes'>00</span><label>Min</label></div>
                        <div class='t-sep'>:</div>
                        <div class='t-seg'><span id='seconds' style='color: #f59e0b; text-shadow: 0 0 30px rgba(245, 158, 11, 0.5);'>00</span><label>Seg</label></div>
                    </div>
                </div>
                <script>
                    function updateTimer() {
                        const timerEl = document.getElementById('timer');
                        if(!timerEl) return;
                        const target = new Date(timerEl.getAttribute('data-target')).getTime();
                        const now = new Date().getTime();
                        const diff = target - now;
                        if (diff <= 0) { document.getElementById('timer').style.display='none'; return; }
                        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                        const s = Math.floor((diff % (1000 * 60)) / 1000);
                        document.getElementById('days').innerText = d.toString().padStart(2, '0');
                        document.getElementById('hours').innerText = h.toString().padStart(2, '0');
                        document.getElementById('minutes').innerText = m.toString().padStart(2, '0');
                        document.getElementById('seconds').innerText = s.toString().padStart(2, '0');
                    }
                    setInterval(updateTimer, 1000);
                    updateTimer();
                </script>
                ";
            }
            ?>

            <!-- Removed hub-container from here -->

            <div id="tabla_Desarrollado">
                <span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
                <p style="font-size: 0.8rem; color: rgba(255,255,255,0.3); margin-top: 0.5rem; font-weight: 700;">
                    Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
                </p>
            </div>
        </section>
    </div>
</body>

</html>