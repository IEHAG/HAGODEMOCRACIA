<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>HAGO Democracia - Criterio Búsqueda</title>
    <link rel="stylesheet" href="../assets/css/Democracia1.css">
    <style>
        .search-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            text-align: left;
        }

        .option-card {
            background: rgba(255, 255, 255, 0.5);
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
        }

        .option-card:hover {
            background: rgba(59, 130, 246, 0.1);
            border-color: var(--primary);
        }

        input[type="radio"] {
            width: 20px;
            height: 20px;
            margin: 0;
        }
    </style>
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
        <section style="max-width: 800px; margin: 3rem auto;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <img src="../assets/imagenes/HAG2.png" alt="Logo" style="max-height: 80px; margin-bottom: 1.5rem;">
                <h1>Criterio de Búsqueda de Estudiantes</h1>
                <p style="color: var(--text-light);">Selecciona un método de búsqueda para la gestión técnica.</p>
            </div>

            <?php
            $busqueda = isset($_POST["buscar"]) ? $_POST["buscar"] : "";
            $clave = strval($busqueda);
            if ($clave !== "soporte") {
                echo "<div style='background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 2rem; border-radius: 15px; text-align: center; border: 1px solid #ef4444;'>
                        <h2 style='margin:0;'>¡ACCESO DENEGADO!</h2>
                        <p>La clave de soporte no es válida.</p>
                        <a href='Acceso_Soporte.php' class='btn' style='margin-top:1rem; display:inline-block;'>Volver</a>
                      </div>";
                exit();
            }
            ?>

            <form action="Buscar_Estudiantes.php" method="post">
                <div class="search-options">
                    <label class="option-card">
                        <input type="radio" name="opcion" value="documento" checked> Documento
                    </label>
                    <label class="option-card">
                        <input type="radio" name="opcion" value="nombre"> Nombre
                    </label>
                    <label class="option-card">
                        <input type="radio" name="opcion" value="grado"> Grado
                    </label>
                    <label class="option-card">
                        <input type="radio" name="opcion" value="grupo"> Grupo
                    </label>
                    <label class="option-card">
                        <input type="radio" name="opcion" value="sede"> Sede
                    </label>
                </div>

                <div
                    style="background: rgba(255, 255, 255, 0.5); padding: 2rem; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.3);">
                    <div style="margin-bottom: 1.5rem;">
                        <label
                            style="display: block; margin-bottom: 0.75rem; font-weight: 800; color: var(--text-light); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Texto
                            a buscar:</label>
                        <input type="text" name="buscar" placeholder="Escribe aquí..." required autofocus>
                    </div>
                    <input type="submit" name="enviando" value="🔍 Iniciar Búsqueda" style="width: 100%;">
                </div>
            </form>

            <div id="tabla_Desarrollado" style="margin-top: 4rem; text-align: center;">
                <span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
                <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;">
                    Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
                </p>
            </div>
        </section>
    </div>
</body>

</html>