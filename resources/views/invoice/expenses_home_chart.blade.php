<?php
use App\Models\Appointment;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctxExpenses = document.getElementById('expensesChart').getContext('2d');

    var expensesChart = new Chart(ctxExpenses, {
        type: 'bar',
        data: {
            labels: @json($expenseslastsixmonths->pluck('month')),
            datasets: [{
                label: '{{ __("general.Expenses") }}',
                data: @json($expenseslastsixmonths->pluck('total')),
                backgroundColor: 'rgba(154, 162, 235, 0.6)',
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
