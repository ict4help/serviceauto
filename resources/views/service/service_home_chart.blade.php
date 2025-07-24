@php
    $userservicelocale = app()->getLocale(); // Laravel locale: 'en' or 'ro'
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // We change the format from yyyy-mm to July, 2000 based on user language locale
    const servicelocale = '{{ $userservicelocale }}'; // Laravel provides this

    const rawServiceLabels = @json($servicelastsixmonths->pluck('month')); // ["2025-03", "2025-04", ...]
    const serviceData = @json($servicelastsixmonths->pluck('service_count'));

    // We change the format from yyyy-mm to July, 2000 based on user language locale
    function formatMonthLabel(ym, servicelocale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1); // JS month is 0-indexed
        return new Intl.DateTimeFormat(servicelocale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedServiceLabels = rawServiceLabels.map(label => formatMonthLabel(label, servicelocale));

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
            labels: formattedServiceLabels,
            datasets: [{
                label: '{{ __("general.Services") }}',
                data: serviceData,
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

    document.getElementById('downloadServicePngChart')?.addEventListener('click', function () {
        const chartServiceCanvas = serviceChart.canvas;
        const chartServiceWidth = chartServiceCanvas.width;
        const chartServiceHeight = chartServiceCanvas.height;

        const ServicePaddingTop = 40; // Space for the title
        const exportServiceCanvas = document.createElement('canvas');
        exportServiceCanvas.width = chartServiceWidth;
        exportServiceCanvas.height = chartServiceHeight + ServicePaddingTop;

        const ctxServicesPng = exportServiceCanvas.getContext('2d');

        // Create a copy of the current image
        const originalService = ctxServicesPng.getImageData(0, 0, chartServiceCanvas.width, chartServiceCanvas.height);

        // Fill white background
        ctxServicesPng.fillStyle = '#ffffff';
        ctxServicesPng.fillRect(0, 0, exportServiceCanvas.width, exportServiceCanvas.height);

        // Add title text
        ctxServicesPng.fillStyle = '#000000';
        ctxServicesPng.font = '16px Arial';
        ctxServicesPng.textAlign = 'left';
        ctxServicesPng.fillText('{{ __("general.Services_Last_Six_Months") }}', 10, 25); // Top title

        // Draw original chart below the title
        ctxServicesPng.drawImage(chartServiceCanvas, 0, ServicePaddingTop);

        // Export to PNG
        const link = document.createElement('a');
        link.download = 'Service_chart_' + servicelocale + '.png';
        link.href = exportServiceCanvas.toDataURL('image/png');
        link.click();

        // Restore original canvas (optional but clean)
        ctxServicesPng.putImageData(originalService, 0, 0);
    });

    // PDF Export
    document.getElementById('downloadServicePdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Services_Last_Six_Months") }}';
        // const currency = servicelocale === 'en' ? 'EUR' : 'RON';
        const firstMonth = formattedServiceLabels[0];
        const lastMonth = formattedServiceLabels[formattedServiceLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);
        // pdf.text(`{{ __("general.Currency") }}: ${currency}`, 40, 85);

        const imgData = serviceChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);
        // pdf.save(`Services_chart_${serviceslocale}.pdf`);

        // Instead of save(), get Blob:
        const pdfBlob = pdf.output('blob');

        // Example: open PDF in new tab
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });
</script>
