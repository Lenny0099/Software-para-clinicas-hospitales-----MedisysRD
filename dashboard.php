<?php
// dashboard.php - archivo corregido para evitar errores de parseo
$title = "Dashboard";

ob_start();
?>

<section class="cards-container">
    <article class="card">
        <h3>Pacientes</h3>
        <p>340 registrados</p>
    </article>

    <article class="card">
        <h3>Citas de hoy</h3>
        <p>27 citas</p>
    </article>

    <article class="card">
        <h3>Doctores activos</h3>
        <p>12 doctores</p>
    </article>
</section>

<section class="panel">
    <h2>Gráficos</h2>

    <div class="chart-grid">
        <div class="chart-card">
            <h3>Pacientes por mes</h3>
            <canvas id="graficoPacientes" width="400" height="200"></canvas>
        </div>
        <div class="chart-card">
            <h3>Estado de citas</h3>
            <canvas id="graficoCitas" width="400" height="200"></canvas>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Gráfico 1 - Pacientes por mes (línea)
    var ctx1 = document.getElementById('graficoPacientes');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Ene','Feb','Mar','Abr','May','Jun'],
                datasets: [{
                    label: 'Pacientes',
                    data: [20,45,60,80,120,150],
                    borderWidth: 3,
                    backgroundColor: 'rgba(78,115,223,0.12)',
                    borderColor: '#4E73DF',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    }

    // Gráfico 2 - Estado de citas (pie)
    var ctx2 = document.getElementById('graficoCitas');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Completadas','Pendientes','Canceladas'],
                datasets: [{
                    data: [60,25,15],
                    backgroundColor: ['#1CC88A','#4E73DF','#E74A3B']
                }]
            },
            options: { responsive: true }
        });
    }
});
</script>

<?php
$content = ob_get_clean();
include 'layout.php';
