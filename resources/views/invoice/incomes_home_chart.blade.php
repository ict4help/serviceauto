<?php
use App\Models\Appointment;
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctxExpenses = document.getElementById('incomesChart').getContext('2d');

    var expensesChart = new Chart(ctxExpenses, {
        type: 'bar',
        data: {
            labels: @json($incomeslastsixmonths->pluck('month')),
            datasets: [{
                label: '{{ __("general.Incomes") }}',
                data: @json($incomeslastsixmonths->pluck('total')),
                // backgroundColor: 'rgba(154, 162, 235, 0.6)',
                backgroundColor: [
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(255, 159, 64, 0.2)',
                  'rgba(255, 205, 86, 0.2)',
                  'rgba(75, 192, 192, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(153, 102, 255, 0.2)',
                  'rgba(201, 203, 207, 0.2)'
                ],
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
