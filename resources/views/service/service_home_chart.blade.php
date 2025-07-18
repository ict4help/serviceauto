<?php
use App\Models\Appointment;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const backgroundPlugin = {
        id: 'customCanvasBackgroundColor',
        beforeDraw: (chart) => {
            const { ctx, chartArea } = chart;
            ctx.save();
            ctx.fillStyle = '#f0f1f1'; // chart background color
            ctx.fillRect(chartArea.left, chartArea.top, chartArea.width, chartArea.height);
            ctx.restore();
        }
    };

    var ctxService = document.getElementById('serviceChart').getContext('2d');

    var serviceChart = new Chart(ctxService, {
        type: 'bar',
        data: {
            labels: @json($serviceCounts->pluck('month')),
            datasets: [{
                label: '{{ __("general.Services") }}',
                data: @json($serviceCounts->pluck('service_count')),
                // backgroundColor: 'rgba(254, 162, 235, 0.6)',
                backgroundColor: [
                    'rgba(201, 203, 207, 0.2)',
                    'rgba(201, 203, 156, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                ],
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: { beginAtZero: false },
                y: { beginAtZero: true }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        },
        plugins: [backgroundPlugin]
    });
</script>
