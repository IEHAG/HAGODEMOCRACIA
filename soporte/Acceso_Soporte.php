<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>HAGO Democracia - Acceso Soporte</title>
    <link rel="stylesheet" href="../assets/css/Democracia1.css">
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="../HAGO_Democracia.php">Inicio</a></li>
                <li><a href="../admin/Acceso_Resultados.php">Dashboard</a></li>
                <li><a href="https://www.iehectorabadgomez.edu.co/" target="_blank">I.E. HAG</a></li>
            </ul>
        </nav>
    </header>
    <div id="contenedor">
        <section style="max-width: 500px; margin: 4rem auto; text-align: center;">
            <div style="margin-bottom: 2rem;">
                <img src="../assets/imagenes/HAG2.png" alt="Logo" style="max-height: 80px; margin-bottom: 1.5rem;">
                <h1 style="font-size: 1.75rem;">Acceso Soporte</h1>
                <p style="color: var(--text-light);">Área restringida para personal técnico institucional.</p>
            </div>

            <form action="Buscar_Por.php" method="post">
                <div style="margin-bottom: 1.5rem; text-align: left;">
                    <label
                        style="display: block; margin-bottom: 0.5rem; font-weight: 800; color: var(--text-light); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Clave
                        Técnica</label>
                    <input type="password" name="buscar" id="documento" placeholder="••••••••" required autofocus
                        style="text-align: center; font-size: 1.5rem; letter-spacing: 4px;">
                </div>

                <div style="margin-top: 2rem;">
                    <input type="submit" name="enviando" value="Ingresar al Panel" style="width: 100%;">
                </div>
            </form>

            <div id="tabla_Desarrollado" style="margin-top: 3rem;">
                <span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
                <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;">
                    Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
                </p>
            </div>
        </section>
    </div>
</body>

</html>