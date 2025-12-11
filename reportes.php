<?php
$title = "Reportes";

$content = '
<section class="panel">
    <h2>Reportes de desempeño</h2>
    <canvas id="reportChart"></canvas>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        new Chart(document.getElementById("reportChart"), {
            type: "bar",
            data: {
                labels: ["Ene","Feb","Mar","Abr"],
                datasets: [{ label: "Ingresos RD$", data: [15000,23000,18000,31000], borderWidth: 2 }]
            }
        });
    });
    </script>
</section>
';
include 'layout.php';
