<?php

    session_start();
    if(!isset($_SESSION['usu'])){
        header("refresh:0; url=login_raiz.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>:: Diario de Hábitos ::</title>
    <link rel="icon" href="imgs/favicon.png">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <h1>:: HÁBITO DIARIO ::</h1>
        </div>
        <nav class="user-menu">
            <span class="bienvenido(a)">Hola, <?php echo($_SESSION['usu']); ?></span>
            <a href="/POI/login/login.php" class="btn-logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main class="dashboard-container">

        <section class="resumen-panel">
            <h2>Tu Progreso de Hoy</h2>
            <div class="estadisticas">
                <div class="stat-card">
                    <span class="stat-numero" id="total-habitos">3</span>
                    <span class="stat-texto">Hábitos Activos</span>
                </div>
                <div class="stat-card">
                    <span class="stat-numero" id="completados-hoy">1</span>
                    <span class="stat-texto">Completados Hoy</span>
                </div>
                <div class="stat-card">
                    <span class="stat-numero" id="mejor-racha">12</span>
                    <span class="stat-texto">Mejor Racha (Días)</span>
                </div>
            </div>
        </section>

        <!--Formulario para agregar un nuevo hábito -->
        <section class="nuevo-habito-panel">
            <h2>Agregar Nuevo Hábito</h2>
            <form id="form-nuevo-habito" action="#" method="POST">
                <div class="form-grupo">
                    <label for="nombre-habito">Nombre del hábito:</label>
                    <input type="text" id="nombre-habito" name="nombre_habito" placeholder="Ej: Programar 1 hora, Leer 20 páginas..." required>
                </div>

                <div class="form-grupo">
                    <label for="categoria-habito">Categoría:</label>
                    <select id="categoria-habito" name="categoria">
                        <option value="estudio">Estudio / Trabajo</option>
                        <option value="salud">Salud / Deporte</option>
                        <option value="personal">Desarrollo Personal</option>
                    </select>
                </div>

                <button type="submit" class="btn-agregar">+ Crear Hábito</button>
            </form>
        </section>

        <section class="lista-habitos-panel">
            <h2>Mis Hábitos Diarios</h2>
            
            <div class="habitos-grid" id="contenedor-habitos">
                <article class="habito-card" data-id="1">
                    <div class="habito-info">
                        <span class="badge-categoria">Estudio / Trabajo</span>
                        <h3>Practicar PHP y MySQL</h3>
                        <p class="racha-actual">Racha actual: <strong>5 días seguidos</strong> </p>
                    </div>
                    <div class="habito-acciones">
                        <form action="#" method="POST" class="form-checkin">
                            <input type="hidden" name="habito_id" value="1">
                            <button type="submit" class="btn-checkin">✔ Marcar Hoy</button>
                        </form>
                        <button type="button" class="btn-eliminar" title="Eliminar hábito">🗑️</button>
                    </div>
                </article>
                <article class="habito-card completado" data-id="2">
                    <div class="habito-info">
                        <span class="badge-categoria">Salud / Deporte</span>
                        <h3>Beber 2 litros de agua</h3>
                        <p class="racha-actual">Racha actual: <strong>12 días seguidos</strong> </p>
                    </div>
                    <div class="habito-acciones">
                        <button type="button" class="btn-checkin-hecho" disabled>✔ ¡Completado!</button>
                        <button type="button" class="btn-eliminar" title="Eliminar hábito">🗑️</button>
                    </div>
                </article>
                <article class="habito-card" data-id="3">
                    <div class="habito-info">
                        <span class="badge-categoria">Desarrollo Personal</span>
                        <h3>Leer 15 páginas de un libro</h3>
                        <p class="racha-actual">Racha actual: <strong>0 días</strong></p>
                    </div>
                    <div class="habito-acciones">
                        <form action="#" method="POST" class="form-checkin">
                            <input type="hidden" name="habito_id" value="3">
                            <button type="submit" class="btn-checkin">✔ Marcar Hoy</button>
                        </form>
                        <button type="button" class="btn-eliminar" title="Eliminar hábito">🗑️</button>
                    </div>
                </article>

            </div>
        </section>

    </main>
    <footer>
        <p>Derechos Reservados Alum.Pedro&copy; 2026</p>
    </footer>

</body>
</html>