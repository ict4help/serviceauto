<?php
use App\Models\Appointment;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctxLabour = document.getElementById('labourChart').getContext('2d');

    var expensesChart = new Chart(ctxLabour, {
        type: 'line',
        data: {
            labels: @json($labourlastsixmonths->pluck('month')),
            datasets: [{
                label: '{{ __("general.Labour_Hours") }}',
                data: @json($labourlastsixmonths->pluck('labourhours')),
                backgroundColor: 'rgba(254, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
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
        }
    });
</script>
