<?php
// layout.php - plantilla maestra para Medisys RD
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' | Medisys RD' : 'Medisys RD' ?></title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <h2 class="logo">Medisys RD</h2>
        <ul class="menu">
            <li><a href="dashboard.php"><i class="fa fa-chart-line"></i> <span>Dashboard</span></a></li>
            <li><a href="pacientes.php"><i class="fa fa-user-injured"></i> <span>Pacientes</span></a></li>
            <li><a href="citas.php"><i class="fa fa-calendar-check"></i> <span>Citas</span></a></li>
            <li><a href="doctores.php"><i class="fa fa-user-md"></i> <span>Doctores</span></a></li>
            <li><a href="historia.php"><i class="fa fa-notes-medical"></i> <span>Historia Clínica</span></a></li>
            <li><a href="facturacion.php"><i class="fa fa-file-invoice-dollar"></i> <span>Facturación</span></a></li>
            <li><a href="reportes.php"><i class="fa fa-chart-pie"></i> <span>Reportes</span></a></li>
            <li><a href="configuracion.php"><i class="fa fa-gear"></i> <span>Configuración</span></a></li>
        </ul>
    </aside>

    <div class="toggle-btn" id="toggle-btn" title="Colapsar menú"><i class="fa-solid fa-bars"></i></div>

    <main class="main-content">
        <header class="top-header">
            <div class="left-buttons">
                <h1><?= isset($title) ? $title : 'Medisys RD' ?></h1>
            </div>
            <div class="right-buttons">
                <button id="darkMode" class="icon-btn" title="Modo oscuro"><i class="fa fa-moon"></i></button>
                <div class="user-info"><i class="fa fa-user"></i> Admin</div>
            </div>
        </header>

        <div class="page-content">
            <?= isset($content) ? $content : '<p>Contenido vacío</p>' ?>
        </div>
    </main>

    <script src="app.js" defer></script>
</body>
</html>
