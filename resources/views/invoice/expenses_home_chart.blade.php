@php
    $userexpenseslocale = app()->getLocale(); // Laravel locale: 'en' or 'ro'
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // We change the format from yyyy-mm to July, 2000 based on user language locale
    const expenseslocale = '{{ $userexpenseslocale }}'; // Laravel provides this

    const formatterExpenses = new Intl.NumberFormat(expenseslocale, {
        style: 'currency',
        currency: expenseslocale === 'en' ? 'EUR' : 'RON',
        minimumFractionDigits: 2
    });

    const rawExpensesLabels = @json($expenseslastsixmonths->pluck('month')); // ["2025-03", "2025-04", ...]
    const expensesData = @json($expenseslastsixmonths->pluck('total'));

    // We change the format from yyyy-mm to July, 2000 based on user language locale
    function formatMonthLabel(ym, expenseslocale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1); // JS month is 0-indexed
        return new Intl.DateTimeFormat(expenseslocale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedExpenseLabels = rawExpensesLabels.map(label => formatMonthLabel(label, expenseslocale));

    var ctxExpensesPngExpenses = document.getElementById('expensesChart').getContext('2d');

    var expensesChart = new Chart(ctxExpensesPngExpenses, {
        type: 'bar',
        data: {
            labels: formattedExpenseLabels,
            datasets: [{
                label: '{{ __("general.Expenses") }}',
                data: expensesData,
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
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatterExpenses.format(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return formatterExpenses.format(context.raw);
                        }
                    }
                },
                legend: {
                    display: false
                }
            }
        }
    });

    // PNG Export
    /*document.getElementById('downloadExpensesPngChart')?.addEventListener('click', function () {
        const link = document.createElement('a');
        link.download = 'expenses_chart_' + expenseslocale + '.png';
        link.href = expensesChart.toBase64Image();  // use expensesChart here
        link.click();
    });*/

    // Here we avoid the dark background sent by convas
    document.getElementById('downloadExpensesPngChart')?.addEventListener('click', function () {
        const chartExpenseCanvas = expensesChart.canvas;
        const chartExpenseWidth = chartExpenseCanvas.width;
        const chartExpenseHeight = chartExpenseCanvas.height;

        const expensePaddingTop = 40; // Space for the title
        const exportExpenseCanvas = document.createElement('canvas');
        exportExpenseCanvas.width = chartExpenseWidth;
        exportExpenseCanvas.height = chartExpenseHeight + expensePaddingTop;

        const ctxExpensesPng = exportExpenseCanvas.getContext('2d');

        // Create a copy of the current image
        const originalExpense = ctxExpensesPng.getImageData(0, 0, chartExpenseCanvas.width, chartExpenseCanvas.height);

        // Fill white background
        ctxExpensesPng.fillStyle = '#ffffff';
        ctxExpensesPng.fillRect(0, 0, exportExpenseCanvas.width, exportExpenseCanvas.height);

        // Add title text
        ctxExpensesPng.fillStyle = '#000000';
        ctxExpensesPng.font = '16px Arial';
        ctxExpensesPng.textAlign = 'left';
        ctxExpensesPng.fillText('{{ __("general.Expenses_Last_Six_Months") }}', 10, 25); // Top title

        // Draw original chart below the title
        ctxExpensesPng.drawImage(chartExpenseCanvas, 0, expensePaddingTop);

        // Export to PNG
        const link = document.createElement('a');
        link.download = 'expenses_chart_' + expenseslocale + '.png';
        link.href = exportExpenseCanvas.toDataURL('image/png');
        link.click();

        // Restore original canvas (optional but clean)
        ctxExpensesPng.putImageData(originalExpense, 0, 0);
    });

    // PDF Export
    document.getElementById('downloadExpensesPdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Expenses_Last_Six_Months") }}';
        // const currency = expenseslocale === 'en' ? 'EUR' : 'RON';
        const firstMonth = formattedExpenseLabels[0];
        const lastMonth = formattedExpenseLabels[formattedExpenseLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);
        // pdf.text(`{{ __("general.Currency") }}: ${currency}`, 40, 85);

        const imgData = expensesChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);
        // pdf.save(`expenses_chart_${expenseslocale}.pdf`);

        // Instead of save(), get Blob:
        const pdfBlob = pdf.output('blob');

        // Example: open PDF in new tab
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });
</script>
