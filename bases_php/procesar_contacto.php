<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Completado - Retro Arcade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="wrapper">
            <span class="logo">RetroArcade</span>
            <nav>
                <a href="index.php?seccion=inicio">Inicio</a>
                <a href="index.php?seccion=unidades">Unidades</a>
                <a href="index.php?seccion=contacto" class="activo">Contacto</a>
            </nav>
        </div>
    </header>

    <main class="wrapper">
        
        <section class="caja-contenido">
            <h1>Jugador Registrado (POST)</h1>
            <p>El servidor recibió correctamente la información de registro enviada por el método POST.</p>

            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <?php
                    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
                    $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
                ?>
                
                <div class="datos-recibidos">
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($nombre); ?></p>
                    <p><strong>Correo electrónico:</strong> <?php echo htmlspecialchars($correo); ?></p>
                </div>

                <p><a href="index.php?seccion=contacto" class="enlace-volver">← Volver a registrar otro usuario</a></p>

            <?php else: ?>
                <div class="alerta-get error">
                    <p>Error: No se han enviado datos por el método POST.</p>
                </div>
                <p><a href="index.php?seccion=contacto" class="enlace-volver">Ir al formulario de contacto</a></p>
            <?php endif; ?>
        </section>

    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Retro Arcade Club - Conexión por PHP</p>
    </footer>

</body>
</html>
