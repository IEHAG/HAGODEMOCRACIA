<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport"
		content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>HAGO Democracia - Resultado Búsqueda</title>
	<link rel="stylesheet" href="../assets/css/Democracia1.css">
	<style>
		.student-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
			gap: 1.5rem;
			margin-bottom: 3rem;
		}

		.student-card {
			background: rgba(255, 255, 255, 0.6);
			backdrop-filter: blur(10px);
			border: 1px solid rgba(255, 255, 255, 0.3);
			border-radius: 20px;
			padding: 1.5rem;
			box-shadow: var(--shadow);
			transition: transform 0.3s ease;
			position: relative;
			overflow: hidden;
			animation: slideIn 0.4s ease-out;
		}

		.student-card:hover {
			transform: translateY(-5px);
			background: white;
		}

		.student-info {
			margin-bottom: 0.5rem;
			font-size: 0.95rem;
			display: flex;
			gap: 0.5rem;
		}

		.student-info strong {
			color: var(--primary);
			width: 100px;
			flex-shrink: 0;
		}

		.badge {
			display: inline-block;
			padding: 0.25rem 0.75rem;
			background: var(--primary);
			color: white;
			border-radius: 50px;
			font-size: 0.8rem;
			font-weight: 800;
			margin-bottom: 1rem;
		}
	</style>
</head>

<body>
	<header>
		<nav>
			<ul>
				<li><a href="../HAGO_Democracia.php">Inicio</a></li>
				<li><a href="Acceso_Soporte.php">Búsqueda</a></li>
				<li><a href="../admin/Acceso_Resultados.php">Dashboard</a></li>
			</ul>
		</nav>
	</header>
	<div id="contenedor">
		<section style="margin-bottom: 2rem;">
			<div style="display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex-wrap: wrap;">
				<div>
					<h1 style="margin: 0;">Resultados de Gestión</h1>
					<p style="color: var(--text-light); margin-top: 0.5rem;">Listado de estudiantes encontrados según el
						criterio.</p>
				</div>
				<img src="../assets/imagenes/HAG2.png" alt="Logo" style="max-height: 60px;">
			</div>
		</section>

		<div class="student-grid">
			<?php
			$busqueda = isset($_POST["buscar"]) ? $_POST["buscar"] : "";
			$opcion = isset($_POST["opcion"]) ? $_POST["opcion"] : "";

			require("../includes/Datos_ConexionBBDD.php");
			$conexion = mysqli_connect($db_host, $db_usuario, $db_clave);
			if (mysqli_connect_errno()) {
				echo "<div class='error'>Error al conectar con la base de datos</div>";
				exit();
			}
			mysqli_select_db($conexion, $db_nombre) or die("No se encuentra la BBDD");
			mysqli_set_charset($conexion, "UTF8");

			$consulta = "";
			switch ($opcion) {
				case "documento":
					$consulta = "SELECT * FROM estudiantes WHERE DOCUMENTO = '$busqueda'";
					break;
				case "nombre":
					$consulta = "SELECT * FROM estudiantes WHERE ESTUDIANTE LIKE '%$busqueda%' ORDER BY GRADO, GRUPO, ESTUDIANTE";
					break;
				case "grado":
					$consulta = "SELECT * FROM estudiantes WHERE GRADO LIKE '%$busqueda%' ORDER BY GRUPO, ESTUDIANTE";
					break;
				case "grupo":
					$consulta = "SELECT * FROM estudiantes WHERE GRUPO LIKE '%$busqueda%' ORDER BY GRADO, GRUPO, ESTUDIANTE";
					break;
				case "sede":
					$consulta = "SELECT * FROM estudiantes WHERE SEDE LIKE '%$busqueda%' ORDER BY GRADO, GRUPO, ESTUDIANTE";
					break;
				default:
					$consulta = "SELECT * FROM estudiantes LIMIT 50";
			}

			$resultados = mysqli_query($conexion, $consulta);
			$Registros = 0;

			while ($fila = mysqli_fetch_array($resultados, MYSQLI_BOTH)) {
				echo "<div class='student-card'>";
				echo "  <span class='badge'>ESTUDIANTE</span>";
				echo "  <div class='student-info'><strong>Nombre:</strong> <span>" . $fila['ESTUDIANTE'] . "</span></div>";
				echo "  <div class='student-info'><strong>Documento:</strong> <span>" . $fila['DOCUMENTO'] . "</span></div>";
				echo "  <div class='student-info'><strong>Grado:</strong> <span>" . $fila['GRADO'] . "</span></div>";
				echo "  <div class='student-info'><strong>Grupo:</strong> <span>" . $fila['GRUPO'] . "</span></div>";
				echo "  <div class='student-info'><strong>Sede:</strong> <span>" . $fila['SEDE'] . "</span></div>";
				echo "  <a href='../votacion/Tarjeton.php?buscar=" . $fila['DOCUMENTO'] . "' class='btn' style='width:100%; margin-top:1.5rem; text-align:center; font-size:0.9rem; padding: 0.75rem;'>🗳️ Abrir Tarjetón</a>";
				echo "</div>";
				$Registros++;
			}

			if ($Registros == 0) {
				echo "</div><section style='text-align:center;'>
                        <h2 style='color:var(--secondary);'>Sin Resultados</h2>
                        <p>No se encontraron datos para '$busqueda'.</p>
                        <a href='Acceso_Soporte.php' class='btn' style='margin-top:2rem; display:inline-block;'>Nueva Búsqueda</a>
                      </section>";
			} else {
				echo "</div>";
				echo "<section style='text-align: center; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 2rem;'>
                        <h3 style='margin:0;'>TOTAL REGISTROS LOCALIZADOS: <span style='color:var(--primary); font-weight:900;'>$Registros</span></h3>
                      </section>";
			}
			mysqli_close($conexion);
			?>
			<div id="tabla_Desarrollado" style="margin-top: 4rem;">
				<span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
				<p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;">
					Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
				</p>
			</div>
		</div>
</body>

</html>