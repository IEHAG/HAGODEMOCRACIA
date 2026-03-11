<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport"
		content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>HAGO Democracia - Registro Procesado</title>
	<link rel="stylesheet" href="../assets/css/Democracia1.css">
</head>

<body>
	<header>
		<nav>
			<ul>
				<li><a href="../HAGO_Democracia.php">Inicio</a></li>
				<li><a href="Acceso_Soporte.php">Gestión</a></li>
				<li><a href="../admin/Acceso_Resultados.php">Dashboard</a></li>
			</ul>
		</nav>
	</header>
	<div id="contenedor">
		<section style="max-width: 600px; margin: 4rem auto; text-align: center;">
			<?php
			$documento = $_GET["documento"] ?? "";
			require("../includes/Datos_ConexionBBDD.php");
			$conexion = mysqli_connect($db_host, $db_usuario, $db_clave);
			if (mysqli_connect_errno()) {
				echo "<h1>Error</h1><p>No se pudo conectar con la base de datos.</p>";
				exit();
			}
			mysqli_select_db($conexion, $db_nombre);
			mysqli_set_charset($conexion, "UTF8");

			$fechaActual = date('d/m/Y');
			// Nota: Este archivo parece ser para otra funcionalidad (sintomas), 
			// pero para consistencia lo dejamos con el estilo premium de Democracia.
			$consulta = "SELECT * FROM votaciones WHERE DOCUMENTO='$documento'";
			$resultados = mysqli_query($conexion, $consulta);

			if (mysqli_num_rows($resultados) > 0) {
				echo "<div style='background: rgba(16, 185, 129, 0.1); padding: 3rem; border-radius: 20px; border: 1px solid var(--accent);'>
                        <div style='font-size: 4rem; margin-bottom: 1rem;'>✅</div>
                        <h1 style='margin:0; font-size: 2rem;'>Voto Registrado</h1>
                        <p style='color: var(--text-light); margin-top: 1rem;'>La participación del documento <strong>$documento</strong> ha sido confirmada en el sistema.</p>
                        <a href='Acceso_Soporte.php' class='btn' style='margin-top: 2rem;'>Volver a Gestión</a>
                      </div>";
			} else {
				echo "<div style='background: rgba(239, 68, 68, 0.1); padding: 3rem; border-radius: 20px; border: 1px solid #ef4444;'>
                        <div style='font-size: 4rem; margin-bottom: 1rem;'>❌</div>
                        <h1 style='margin:0; font-size: 2rem; color: #ef4444;'>Error de Registro</h1>
                        <p style='color: var(--text-light); margin-top: 1rem;'>No se encontró un registro activo para este documento.</p>
                        <a href='Acceso_Soporte.php' class='btn' style='margin-top: 2rem; background: #ef4444;'>Reintentar</a>
                      </div>";
			}
			mysqli_close($conexion);
			?>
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