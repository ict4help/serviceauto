@php
    $userincomeslocale = app()->getlocale(); // Laravel locale: 'en' or 'ro'
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // We change the format from yyyy-mm to July, 2000 based on user language locale
    const incomeslocale = '{{ $userincomeslocale }}'; // Laravel provides this

    const formatterIncomes = new Intl.NumberFormat(incomeslocale, {
        style: 'currency',
        currency: incomeslocale === 'en' ? 'EUR' : 'RON',
        minimumFractionDigits: 2
    });

    const rawIncomeLabels = @json($incomeslastsixmonths->pluck('month')); // ["2025-03", "2025-04", ...]
    const incomeData = @json($incomeslastsixmonths->pluck('total'));

    // We change the format from yyyy-mm to July, 2000 based on user language incomeslocale
    function formatMonthLabel(ym, incomeslocale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1); // JS month is 0-indexed
        return new Intl.DateTimeFormat(incomeslocale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedIncomeLabels = rawIncomeLabels.map(label => formatMonthLabel(label, incomeslocale));

    var ctxIncomes = document.getElementById('incomesChart').getContext('2d');

    var incomesChart = new Chart(ctxIncomes, {
        type: 'line',
        data: {
            labels: formattedIncomeLabels,
            datasets: [{
                label: '{{ __("general.Incomes") }}',
                data: incomeData,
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
                x: {
                    ticks: {
                        font: {
                            size: 12  // 👈 smaller X axis labels
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12  // 👈 smaller X axis labels
                        },
                        callback: function(value) {
                            return formatterIncomes.format(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return formatterIncomes.format(context.raw);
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
    /*document.getElementById('downloadIncomesPngChart')?.addEventListener('click', function () {
        const link = document.createElement('a');
        link.download = 'incomes_chart_' + incomeslocale + '.png';
        link.href = incomesChart.toBase64Image();  // use incomesChart here
        link.click();
    });*/

    // Here we avoid the dark background sent by convas
    document.getElementById('downloadIncomesPngChart')?.addEventListener('click', function () {
        const chartIncomeCanvas = incomesChart.canvas;
        const chartIncomeWidth = chartIncomeCanvas.width;
        const chartIncomeHeight = chartIncomeCanvas.height;

        const incomePaddingTop = 40; // Space for the title
        const exportIncomeCanvas = document.createElement('canvas');
        exportIncomeCanvas.width = chartIncomeWidth;
        exportIncomeCanvas.height = chartIncomeHeight + incomePaddingTop;

        const ctxIncomesPng = exportIncomeCanvas.getContext('2d');

        // Create a copy of the current image
        const originalIncome = ctxIncomesPng.getImageData(0, 0, chartIncomeCanvas.width, chartIncomeCanvas.height);

        // Fill white background
        ctxIncomesPng.fillStyle = '#ffffff';
        ctxIncomesPng.fillRect(0, 0, exportIncomeCanvas.width, exportIncomeCanvas.height);

        // Add title text
        ctxIncomesPng.fillStyle = '#000000';
        ctxIncomesPng.font = '16px Arial';
        ctxIncomesPng.textAlign = 'left';
        ctxIncomesPng.fillText('{{ __("general.Incomes_Last_Six_Months") }}', 10, 25); // Top title

        // Draw original chart below the title
        ctxIncomesPng.drawImage(chartIncomeCanvas, 0, incomePaddingTop);

        // Export to PNG
        const link = document.createElement('a');
        link.download = 'incomes_chart_' + incomeslocale + '.png';
        link.href = exportIncomeCanvas.toDataURL('image/png');
        link.click();

        // Restore original canvas (optional but clean)
        ctxIncomesPng.putImageData(originalIncome, 0, 0);
    });

    // PDF Export
    document.getElementById('downloadIncomesPdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Incomes_Last_Six_Months") }}';
        // const currency = incomeslocale === 'en' ? 'EUR' : 'RON';
        const firstMonth = formattedIncomeLabels[0];
        const lastMonth = formattedIncomeLabels[formattedIncomeLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);
        // pdf.text(`{{ __("general.Currency") }}: ${currency}`, 40, 85);

        const imgData = incomesChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);
        // pdf.save(`incomes_chart_${incomeslocale}.pdf`);

        // Instead of save(), get Blob:
        const pdfBlob = pdf.output('blob');

        // Example: open PDF in new tab
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });

</script>
