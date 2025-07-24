@php
    $userlabourlocale = app()->getLocale(); // Laravel locale: 'en' or 'ro'
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // We change the format from yyyy-mm to July, 2000 based on user language locale
    const labourlocale = '{{ $userlabourlocale }}'; // Laravel provides this

    const rawLabourLabels = @json($labourlastsixmonths->pluck('month')); // ["2025-03", "2025-04", ...]
    const labourData = @json($labourlastsixmonths->pluck('labourhours'));

    // We change the format from yyyy-mm to July, 2000 based on user language locale
    function formatMonthLabel(ym, labourlocale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1); // JS month is 0-indexed
        return new Intl.DateTimeFormat(labourlocale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedLabourLabels = rawLabourLabels.map(label => formatMonthLabel(label, labourlocale));

    var ctxLabour = document.getElementById('labourChart').getContext('2d');

    var labourChart = new Chart(ctxLabour, {
        type: 'line',
        data: {
            labels: formattedLabourLabels,
            datasets: [{
                label: '{{ __("general.Labour_Hours") }}',
                data: labourData,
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

    document.getElementById('downloadLabourPngChart')?.addEventListener('click', function () {
        const chartLabourCanvas = labourChart.canvas;
        const chartLabourWidth = chartLabourCanvas.width;
        const chartLabourHeight = chartLabourCanvas.height;

        const LabourPaddingTop = 40; // Space for the title
        const exportLabourCanvas = document.createElement('canvas');
        exportLabourCanvas.width = chartLabourWidth;
        exportLabourCanvas.height = chartLabourHeight + LabourPaddingTop;

        const ctxLaboursPng = exportLabourCanvas.getContext('2d');

        // Create a copy of the current image
        const originalLabour = ctxLaboursPng.getImageData(0, 0, chartLabourCanvas.width, chartLabourCanvas.height);

        // Fill white background
        ctxLaboursPng.fillStyle = '#ffffff';
        ctxLaboursPng.fillRect(0, 0, exportLabourCanvas.width, exportLabourCanvas.height);

        // Add title text
        ctxLaboursPng.fillStyle = '#000000';
        ctxLaboursPng.font = '16px Arial';
        ctxLaboursPng.textAlign = 'left';
        ctxLaboursPng.fillText('{{ __("general.Labour_Last_Six_Months") }}', 10, 25); // Top title

        // Draw original chart below the title
        ctxLaboursPng.drawImage(chartLabourCanvas, 0, LabourPaddingTop);

        // Export to PNG
        const link = document.createElement('a');
        link.download = 'Labours_chart_' + labourlocale + '.png';
        link.href = exportLabourCanvas.toDataURL('image/png');
        link.click();

        // Restore original canvas (optional but clean)
        ctxLaboursPng.putImageData(originalLabour, 0, 0);
    });

    // PDF Export
    document.getElementById('downloadLabourPdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Labour_Last_Six_Months") }}';
        // const currency = labourslocale === 'en' ? 'EUR' : 'RON';
        const firstMonth = formattedLabourLabels[0];
        const lastMonth = formattedLabourLabels[formattedLabourLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);
        // pdf.text(`{{ __("general.Currency") }}: ${currency}`, 40, 85);

        const imgData = labourChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);
        // pdf.save(`Labours_chart_${labourslocale}.pdf`);

        // Instead of save(), get Blob:
        const pdfBlob = pdf.output('blob');

        // Example: open PDF in new tab
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });
</script>
