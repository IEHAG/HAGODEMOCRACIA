<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport"
		content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>HAGO Democracia - REGISTRAR VOTACIÓN</title>
	<link rel="stylesheet" href="../assets/css/Democracia1.css">
	<style>
		.success-card {
			text-align: center;
			padding: 4rem 2rem;
			animation: fadeIn 1s ease-out;
		}

		.icon-circle {
			width: 100px;
			height: 100px;
			background: var(--accent);
			color: white;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 3rem;
			margin: 0 auto 2rem;
			box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
		}
	</style>
</head>

<body>
	<header>
		<nav>
			<ul>
				<li><a href="../HAGO_Democracia.php">Inicio</a></li>
				<li><a href="https://www.iehectorabadgomez.edu.co/" target="_blank">I.E. HAG</a></li>
			</ul>
		</nav>
	</header>
	<div id="contenedor">
		<?php
		$documento = $_GET["documento"];
		$nombre = $_GET["nombre"];
		$grado = $_GET["grado"];
		$grupo = $_GET["grupo"];
		$sede = $_GET["sede"];
		$fecha = $_GET["fecha"];
		$contraloria = $_GET["contraloria"];
		$personeria = $_GET["personeria"];
		$soyed = $_GET["soyed"];

		require("../includes/Datos_ConexionBBDD.php");
		$conexion = mysqli_connect($db_host, $db_usuario, $db_clave);

		if (mysqli_connect_errno()) {
			echo "<section><h1>Error</h1><p>Error al conectar con la Base de Datos</p></section>";
			exit();
		}

		mysqli_select_db($conexion, $db_nombre) or die("No se encuentra la BBDD");
		mysqli_set_charset($conexion, "UTF8");

		$consulta = "SELECT * FROM votaciones WHERE DOCUMENTO = '$documento'";
		$resultados = mysqli_query($conexion, $consulta);
		if (mysqli_fetch_array($resultados, MYSQLI_BOTH)) {
			echo "<section class='success-card'>
                    <h1 style='color:var(--secondary);'>Ya habías votado</h1>
                    <p>Este sistema solo permite un voto por estudiante.</p>
                    <div style='margin-top:2rem;'><a href='../HAGO_Democracia.php' class='btn'>Volver al Inicio</a></div>
                  </section>";
			exit();
		}

		$consulta = "INSERT INTO votaciones (DOCUMENTO, NOMBRE, GRADO, GRUPO, SEDE, FECHA, CONTRALORIA, PERSONERIA, SOYED)
			 VALUES ('$documento', '$nombre', '$grado', '$grupo', '$sede', '$fecha', '$contraloria', '$personeria', '$soyed')";

		$resultados = mysqli_query($conexion, $consulta);

		if ($resultados == false) {
			echo "<section><h1>Error</h1><p>No se pudo registrar tu voto en este momento.</p></section>";
		} else {
			echo "<section class='success-card'>
                    <div class='icon-circle'>✓</div>
                    <h1>¡Voto Registrado!</h1>
                    <p style='font-size:1.2rem; color:var(--text-light);'>Gracias, <strong>" . $nombre . "</strong>.</p>
                    <p style='margin-bottom:2rem;'>Tu participación fortalece nuestra democracia institucional.</p>
                    <a href='../HAGO_Democracia.php' class='btn'>Finalizar Proceso</a>
                  </section>
			<div id='tabla_Desarrollado'>
				<span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
				<p style='font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;'>
					Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
				</p>
			</div>";
		}
		mysqli_close($conexion);
		?>
	</div>
</body>

</html>