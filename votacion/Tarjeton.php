<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport"
		content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>HAGO Democracia - Tarjetón</title>
	<link rel="stylesheet" href="../assets/css/Democracia1.css">
	<style>
		.floating-section {
			text-align: center;
			padding: 2rem;
			animation: fadeIn 1s ease-out;
			background: transparent !important;
			border: none !important;
			box-shadow: none !important;
			backdrop-filter: none !important;
		}

		.floating-logo {
			max-height: 100px;
			filter: drop-shadow(0 15px 25px rgba(79, 70, 229, 0.2));
			transition: transform 0.3s ease;
		}

		.floating-logo:hover {
			transform: scale(1.1);
		}

		.category-badge {
			height: 80px;
			width: auto;
			border-radius: 16px;
			box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
			border: 3px solid var(--white);
			transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
			background: var(--white);
			padding: 4px;
		}

		.category-badge:hover {
			transform: rotate(-3deg) scale(1.15);
			box-shadow: 0 15px 30px rgba(79, 70, 229, 0.2);
			border-color: var(--primary-light);
		}

		/* CANDIDATE PHOTO STYLES */
		.candidate-image-wrapper {
			width: 100%;
			height: 220px;
			border-radius: 12px;
			overflow: hidden;
			margin-bottom: 0.75rem;
			background: #f8fafc;
			border: 1px solid rgba(0, 0, 0, 0.05);
		}

		.candidate-photo {
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center 15%;
			transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
			will-change: transform;
			transform: translateZ(0);
			/* GPU acceleration */
		}

		.candidate-card:hover .candidate-photo {
			transform: scale(1.08) translateZ(0);
		}

		.candidate-card {
			padding: 1rem;
			min-height: 280px;
			will-change: transform, box-shadow;
			transform: translateZ(0);
		}

		.candidate-name {
			font-size: 0.9rem;
			margin: 0.5rem 0;
			line-height: 1.2;
			height: 2.4em;
			display: flex;
			align-items: center;
			justify-content: center;
		}

		.candidate-grid {
			grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
			gap: 1rem;
		}

		@keyframes selectPulse {
			0% {
				transform: scale(1);
			}

			50% {
				transform: scale(1.05);
			}

			100% {
				transform: scale(1);
			}
		}

		.candidate-card.selected {
			animation: selectPulse 0.3s ease-out;
		}

		.candidate-number {
			position: absolute;
			top: 10px;
			left: 10px;
			background: var(--primary);
			color: var(--white);
			width: 35px;
			height: 35px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			font-weight: 900;
			font-size: 1.2rem;
			box-shadow: 0 4px 10px rgba(79, 70, 229, 0.4);
			z-index: 5;
			border: 2px solid var(--white);
		}

		.wizard-step {
			display: none;
			animation: fadeIn 0.4s ease-out;
			contain: content;
			/* Rendering optimization */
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
		<section class="floating-section">
			<div style="display: flex; align-items: center; justify-content: center; gap: 2rem;">
				<a href="https://www.iehectorabadgomez.edu.co/" target="_blank">
					<img src="../assets/imagenes/HAG2.png" class="floating-logo" alt="Logo" loading="lazy">
				</a>
				<h1 style="margin: 0; text-align: left;">Tarjetón Abadista</h1>
			</div>
		</section>
	</div>

	<?php
	$busqueda = $_GET["buscar"];
	require("../includes/Datos_ConexionBBDD.php");
	$conexion = mysqli_connect($db_host, $db_usuario, $db_clave);

	if (mysqli_connect_errno()) {
		echo "<section><h1>Error de Conexión</h1><p>No se pudo conectar con la base de datos.</p></section>";
		exit();
	}

	mysqli_select_db($conexion, $db_nombre) or die("No se encuentra la BBDD");
	mysqli_set_charset($conexion, "UTF8");

	// Verificar si ya votó
	$consulta = "SELECT * FROM votaciones WHERE DOCUMENTO = '$busqueda'";
	$resultados = mysqli_query($conexion, $consulta);
	if (mysqli_fetch_array($resultados, MYSQLI_BOTH)) {
		echo "<div id='contenedor'><section style='text-align:center;'>
                <h1 style='color:var(--secondary);'>¡Ya has votado!</h1>
                <p>Este documento ya registra una votación en el sistema.</p>
                <div style='margin-top:2rem;'><a href='../HAGO_Democracia.php' class='btn'>Volver al Inicio</a></div>
              </section></div>";
		exit();
	}

	$consulta = "SELECT * FROM estudiantes WHERE DOCUMENTO = '$busqueda'";
	$resultados = mysqli_query($conexion, $consulta);
	$fila = mysqli_fetch_array($resultados, MYSQLI_BOTH);

	if (!$fila) {
		echo "<div id='contenedor'><section style='text-align:center;'>
                <h1>No encontrado</h1>
                <p>No se encontraron datos para el documento ingresado.</p>
                <div style='margin-top:2rem;'><a href='HAGO_Democracia2.php' class='btn'>Intentar de nuevo</a></div>
              </section></div>";
		exit();
	}

	ini_set('date.timezone', 'America/Bogota');
	$fechaActual = date('d/m/Y');
	?>

	<div id="contenedor">
		<!-- Progress Bar -->
		<div class="progress-container">
			<div id="progressBar" class="progress-bar"></div>
		</div>

		<form id="votingWizard" action="Registrar_Votacion.php" method="GET">
			<!-- Hidden inputs for student info -->
			<input type="hidden" name="documento" value="<?php echo $fila['DOCUMENTO']; ?>">
			<input type="hidden" name="nombre" value="<?php echo $fila['ESTUDIANTE']; ?>">
			<input type="hidden" name="grado" value="<?php echo $fila['GRADO']; ?>">
			<input type="hidden" name="grupo" value="<?php echo $fila['GRUPO']; ?>">
			<input type="hidden" name="sede" value="<?php echo $fila['SEDE']; ?>">
			<input type="hidden" name="fecha" value="<?php echo $fechaActual; ?>">

			<!-- Paso 1: Bienvenida e Información -->
			<div class="wizard-step active" id="step0">
				<section>
					<h2>👋 ¡Hola, <?php echo $fila['ESTUDIANTE']; ?>!</h2>
					<p style="color:var(--text-light); margin-bottom:2rem;">Verifica tus datos antes de comenzar la votación:
					</p>

					<div
						style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
						<div style="background:rgba(0,0,0,0.03); padding:1rem; border-radius:12px;">
							<label
								style="display:block; font-size:0.75rem; font-weight:800; color:var(--text-light);">DOCUMENTO</label>
							<span
								style="display:block; font-size:1.1rem; color:var(--text); text-align:left;"><?php echo $fila['DOCUMENTO']; ?></span>
						</div>
						<div style="background:rgba(0,0,0,0.03); padding:1rem; border-radius:12px;">
							<label style="display:block; font-size:0.75rem; font-weight:800; color:var(--text-light);">GRADO /
								GRUPO</label>
							<span
								style="display:block; font-size:1.1rem; color:var(--text); text-align:left;"><?php echo $fila['GRADO'] . " - " . $fila['GRUPO']; ?></span>
						</div>
						<div style="background:rgba(0,0,0,0.03); padding:1rem; border-radius:12px;">
							<label
								style="display:block; font-size:0.75rem; font-weight:800; color:var(--text-light);">SEDE</label>
							<span
								style="display:block; font-size:1.1rem; color:var(--text); text-align:left;"><?php echo $fila['SEDE']; ?></span>
						</div>
					</div>

					<div style="text-align: center;">
						<button type="button" onclick="nextStep(1)">Comenzar Votación</button>
					</div>
				</section>
			</div>

			<!-- Paso 2: Contraloría -->
			<div class="wizard-step" id="step1">
				<section>
					<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
						<div>
							<h2 style="margin:0;">🗳️ Contraloría</h2>
							<p style="color:var(--text-light); margin:0;">Selecciona a tu candidato favorito</p>
						</div>
						<img src="../assets/imagenes/Contraloria.png" class="category-badge" alt="Contraloría" loading="lazy">
					</div>

					<div class="candidate-grid">
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC01')">
							<div class="candidate-number">1</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/1.Saray Michel Castaño Correa.jpg" class="candidate-photo" alt="CC01"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">SARAY MICHEL CASTAÑO CORREA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC02')">
							<div class="candidate-number">2</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/2.Jesús David Mendoza Restrepo.jpg" class="candidate-photo" alt="CC02"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">JESÚS DAVID MENDOZA RESTREPO</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC03')">
							<div class="candidate-number">3</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/3.Manuel Santiago Salazar Montealegre.jpg" class="candidate-photo"
									alt="CC03" loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">MANUEL SANTIAGO SALAZAR MONTEALEGRE</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC04')">
							<div class="candidate-number">4</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/4.Karol Lizeth Medellín Anaya.jpg" class="candidate-photo" alt="CC04"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">KAROL LISETH MEDELLÍN ANAYA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC05')">
							<div class="candidate-number">5</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/5.Sara Bolívar Zapata.jpg" class="candidate-photo" alt="CC05"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">SARA BOLÍVAR ZAPATA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CC06')">
							<div class="candidate-number">6</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/6.Nicolle Dahiana Arroyave Sepúlveda.jpg" class="candidate-photo"
									alt="CC06" loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">NICOLLE DAHIANA ARROYAVE SEPÚLVEDA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'contraloria', 'CCBLANCO')">
							<div class="candidate-image-wrapper"
								style="display: flex; align-items: center; justify-content: center; background: #f1f5f9;">
								<span style="font-size: 3rem; filter: grayscale(1);">🗳️</span>
							</div>
							<div class="candidate-name" style="color:var(--text-light);">VOTO EN BLANCO</div>
						</div>
					</div>
					<input type="hidden" name="contraloria" id="contraloriaInp" required>

					<div style="text-align: center; margin-top: 3rem; display:flex; justify-content:center; gap:1rem;">
						<button type="button" class="btn-secondary" onclick="prevStep(0)"
							style="background:#e2e8f0; color:var(--text);">Atrás</button>
						<button type="button" id="next1" disabled onclick="nextStep(2)">Siguiente Paso</button>
					</div>
				</section>
			</div>

			<!-- Paso 3: Personería -->
			<div class="wizard-step" id="step2">
				<section>
					<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
						<div>
							<h2 style="margin:0;">🗳️ Personería</h2>
							<p style="color:var(--text-light); margin:0;">Tu voz en la institución</p>
						</div>
						<img src="../assets/imagenes/Personeria.png" class="category-badge" alt="Personería">
					</div>

					<div class="candidate-grid">
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CP01')">
							<div class="candidate-number">1</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/1.Juan Pablo Legarda Velásquez.jpg" class="candidate-photo" alt="CP01"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">JUAN PABLO LEGARDA VELÁSQUEZ</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CP02')">
							<div class="candidate-number">2</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/2.Samantha Rivera Posada.jpg" class="candidate-photo" alt="CP02"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">SAMANTHA RIVERA POSADA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CP03')">
							<div class="candidate-number">3</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/3.Miguel Ángel Gallego Londoño.jpg" class="candidate-photo" alt="CP03"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">MIGUEL ÁNGEL GALLEGO LONDOÑO</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CP04')">
							<div class="candidate-number">4</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/4.Danny Vásquez Tascón.jpg" class="candidate-photo" alt="CP04"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">DANNY VÁSQUEZ TASCÓN</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CP05')">
							<div class="candidate-number">5</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/5.Manuela Vallejo Ledesma.jpg" class="candidate-photo" alt="CP05"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">MANUELA VALLEJO LEDESMA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'personeria', 'CPBLANCO')">
							<div class="candidate-image-wrapper"
								style="display: flex; align-items: center; justify-content: center; background: #f1f5f9;">
								<span style="font-size: 3rem; filter: grayscale(1);">🗳️</span>
							</div>
							<div class="candidate-name" style="color:var(--text-light);">VOTO EN BLANCO</div>
						</div>
					</div>
					<input type="hidden" name="personeria" id="personeriaInp" required>

					<div style="text-align: center; margin-top: 3rem; display:flex; justify-content:center; gap:1rem;">
						<button type="button" onclick="prevStep(1)"
							style="background:#e2e8f0; color:var(--text);">Atrás</button>
						<button type="button" id="next2" disabled onclick="nextStep(3)">Siguiente Paso</button>
					</div>
				</section>
			</div>

			<!-- Paso 4: Líder Soyed -->
			<div class="wizard-step" id="step3">
				<section>
					<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
						<div>
							<h2 style="margin:0;">🗳️ Líder Soyed</h2>
							<p style="color:var(--text-light); margin:0;">Liderazgo y compromiso</p>
						</div>
						<img src="../assets/imagenes/Soyed.png" class="category-badge" alt="Soyed">
					</div>

					<div class="candidate-grid">
						<div class="candidate-card" onclick="selectCandidate(this, 'soyed', 'CS01')">
							<div class="candidate-number">1</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/1.María de los Ángeles Usuga...png" class="candidate-photo" alt="CS01"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">MARÍA DE LOS ÁNGELES ÚSUGA</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'soyed', 'CS03')">
							<div class="candidate-number">3</div>
							<div class="candidate-image-wrapper">
								<img src="../Candidatos/3.Javier David Bermúdez.jpg" class="candidate-photo" alt="CS03"
									loading="lazy" decoding="async">
							</div>
							<div class="candidate-name">JAVIER DAVID BERMÚDEZ</div>
						</div>
						<div class="candidate-card" onclick="selectCandidate(this, 'soyed', 'CSBLANCO')">
							<div class="candidate-image-wrapper"
								style="display: flex; align-items: center; justify-content: center; background: #f1f5f9;">
								<span style="font-size: 3rem; filter: grayscale(1);">🗳️</span>
							</div>
							<div class="candidate-name" style="color:var(--text-light);">VOTO EN BLANCO</div>
						</div>
					</div>
					<input type="hidden" name="soyed" id="soyedInp" required>

					<div style="text-align: center; margin-top: 3rem; display:flex; justify-content:center; gap:1rem;">
						<button type="button" onclick="prevStep(2)"
							style="background:#e2e8f0; color:var(--text);">Atrás</button>
						<input type="submit" id="finish" value="Finalizar Votación" disabled>
					</div>
				</section>
			</div>
			<div id="tabla_Desarrollado">
				<span>Desarrollado por: Doc. Ing. Luis Emilio Montoya A.</span>
				<p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem; font-weight: 700;">
					Interfaz Ultra-Premium Modernizada por Ing Víctor Cañola &copy; 2026
				</p>
			</div>
		</form>
	</div>

	<script>
		let currentStep = 0;
		const totalSteps = 3;

		function updateProgress() {
			const progress = (currentStep / totalSteps) * 100;
			document.getElementById('progressBar').style.width = progress + '%';
		}

		function nextStep(step) {
			document.getElementById('step' + currentStep).classList.remove('active');
			currentStep = step;
			document.getElementById('step' + currentStep).classList.add('active');
			updateProgress();
			window.scrollTo(0, 0);
		}

		function prevStep(step) {
			document.getElementById('step' + currentStep).classList.remove('active');
			currentStep = step;
			document.getElementById('step' + currentStep).classList.add('active');
			updateProgress();
			window.scrollTo(0, 0);
		}

		function selectCandidate(card, category, value) {
			// Remove selection from others in the same group
			const stepDiv = card.closest('.wizard-step');
			if (!stepDiv) return;

			stepDiv.querySelectorAll('.candidate-card').forEach(c => c.classList.remove('selected'));

			// Highlight selected
			card.classList.add('selected');

			// Set input value
			const input = document.getElementById(category + 'Inp');
			if (input) input.value = value;

			// Enable navigation buttons
			const btnMap = {
				'contraloria': 'next1',
				'personeria': 'next2',
				'soyed': 'finish'
			};

			const btnId = btnMap[category];
			if (btnId) {
				const btn = document.getElementById(btnId);
				if (btn) btn.disabled = false;
			}
		}

		updateProgress();
	</script>
	<?php mysqli_close($conexion); ?>
</body>

</html>