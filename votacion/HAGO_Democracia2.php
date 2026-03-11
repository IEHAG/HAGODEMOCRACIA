<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport"
		content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>HAGO Democracia - Búsqueda</title>
	<link rel="stylesheet" href="../assets/css/Democracia1.css">
</head>

<body>
	<header>
		<nav>
			<ul>
				<li><a href="../HAGO_Democracia.php">Inicio</a></li>
				<li><a href="../admin/Acceso_Resultados.php">Resultados</a></li>
				<li><a href="../assets/imagenes/Como Votar3.pdf" target="_blank">Ayuda</a></li>
			</ul>
		</nav>
	</header>
	<div id="contenedor">
		<section style="max-width: 600px; margin: 4rem auto; text-align: center;">
			<div style="margin-bottom: 3rem;">
				<img src="../assets/imagenes/HAG2.png" alt="Logo" style="max-height: 100px; margin-bottom: 2rem;">
				<h1>Búsqueda Institucional</h1>
				<p style="color: var(--text-light); font-size: 1.1rem;">Ingresa tu número de documento para acceder al
					tarjetón virtual.</p>
			</div>

			<form action="Tarjeton.php" method="GET">
				<div style="text-align: left; margin-bottom: 2rem;">
					<label for="buscar"
						style="display: block; font-weight: 800; margin-bottom: 0.75rem; color: var(--text-light); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Documento
						de Identidad:</label>
					<input type="text" name="buscar" id="buscar" placeholder="Ej: 1023456789" required autofocus
						style="font-size: 1.25rem;">
				</div>

				<div style="margin-bottom: 2rem;">
					<input type="submit" name="enviando" value="Validar y Votar" style="width: 100%;">
				</div>

				<div id="tabla_Desarrollado" style="margin-top: 4rem;">
					<span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
					<p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;">
						Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
					</p>
				</div>
			</form>
		</section>
	</div>

</body>

</html>