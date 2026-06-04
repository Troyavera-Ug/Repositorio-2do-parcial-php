<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retro Arcade Club</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="wrapper">
            <span class="logo">RetroArcade</span>
            <nav>
                <a href="index.php?seccion=inicio" class="<?php echo (!isset($_GET['seccion']) || $_GET['seccion'] === 'inicio') ? 'activo' : ''; ?>">Inicio</a>
                <a href="index.php?seccion=unidades" class="<?php echo (isset($_GET['seccion']) && $_GET['seccion'] === 'unidades') ? 'activo' : ''; ?>">Unidades</a>
                <a href="index.php?seccion=contacto" class="<?php echo (isset($_GET['seccion']) && $_GET['seccion'] === 'contacto') ? 'activo' : ''; ?>">Contacto</a>
            </nav>
        </div>
    </header>

    <main class="wrapper">
        
        <?php
            $seccion = isset($_GET['seccion']) ? $_GET['seccion'] : 'inicio';
        ?>

        <div class="alerta-get">
            <p>Sección activa mediante GET: <strong><?php echo htmlspecialchars($seccion); ?></strong></p>
        </div>

        <?php if ($seccion === 'inicio'): ?>
            <section class="caja-contenido">
                <h1>Club de Videojuegos Retro</h1>
                <p>Bienvenido al espacio dedicado a las consolas y juegos clásicos que marcaron época. Explora nuestras unidades de juego disponibles o ponte en contacto con nosotros.</p>
                <p>Navega a través del menú superior para ver cómo PHP procesa cada una de las páginas.</p>
            </section>

        <?php elseif ($seccion === 'unidades'): ?>
            <section class="caja-contenido">
                <h1>Unidades de Juego Disponibles</h1>
                <p>Estas son las plataformas arcade y consolas clásicas que tenemos en exhibición esta semana:</p>
                
                <table class="tabla-retro">
                    <thead>
                        <tr>
                            <th>Consola / Arcade</th>
                            <th>Año de Lanzamiento</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pac-Man Arcade Machine</td>
                            <td>1980</td>
                            <td class="disponible">Activo</td>
                        </tr>
                        <tr>
                            <td>Super Nintendo (SNES)</td>
                            <td>1990</td>
                            <td class="disponible">Activo</td>
                        </tr>
                        <tr>
                            <td>Sega Genesis</td>
                            <td>1988</td>
                            <td class="mantenimiento">Mantenimiento</td>
                        </tr>
                    </tbody>
                </table>
            </section>

        <?php elseif ($seccion === 'contacto'): ?>
            <section class="caja-contenido">
                <h1>Únete al Club</h1>
                <p>Ingresa tus datos a continuación para recibir noticias de nuestros próximos torneos y eventos especiales (Envío por POST):</p>
                
                <form action="procesar_contacto.php" method="POST">
                    <div class="campo-formulario">
                        <label for="nombre">Nombre de jugador:</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Alex99" required>
                    </div>
                    <div class="campo-formulario">
                        <label for="correo">Correo de contacto:</label>
                        <input type="email" id="correo" name="correo" placeholder="jugador@correo.com" required>
                    </div>
                    <button type="submit">Registrar Datos</button>
                </form>
            </section>

        <?php else: ?>
            <section class="caja-contenido">
                <h1>Sección no encontrada</h1>
                <p>Lo sentimos, el juego o sección que buscas no existe.</p>
                <p><a href="index.php?seccion=inicio">Regresar al Inicio</a></p>
            </section>
        <?php endif; ?>

    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Retro Arcade Club - Conexión por PHP</p>
    </footer>

</body>
</html>
