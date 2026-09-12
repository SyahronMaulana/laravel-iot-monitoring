<x-app-layout>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Control Room Dashboard</h1>
            <div class="muted">Rata-rata realtime seluruh node untuk 24 jam terakhir, dikelompokkan per jam.</div>
        </div>
    </div>

    <div class="panel p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Grafik Rata-rata Semua Node</h2>
            <span class="muted small">Pembaruan otomatis setiap 60 detik</span>
        </div>
        <canvas id="averageChart" height="110"></canvas>
    </div>

    @push('scripts')
    <script>
    const averageChart = new Chart(document.getElementById('averageChart'), {
        type: 'line',
        data: { labels: [], datasets: [
            { label: 'Rata-rata Suhu (C)', data: [], borderColor: '#ff4d5f', tension: .25 },
            { label: 'Rata-rata Kelembapan (%)', data: [], borderColor: '#20c997', tension: .25 },
            { label: 'Rata-rata Asap/Gas', data: [], borderColor: '#ffc107', tension: .25, yAxisID: 'y1' }
        ]},
        options: { responsive: true, interaction: { mode: 'index' }, plugins: { legend: { labels: { color: '#e7edf4' } } }, scales: { x: { ticks: { color: '#91a0af' } }, y: { ticks: { color: '#91a0af' } }, y1: { position: 'right', ticks: { color: '#91a0af' } } } }
    });

    async function loadAverageChart() {
        const response = await fetch('{{ route('dashboard.chart') }}');
        const data = await response.json();
        averageChart.data.labels = data.labels;
        averageChart.data.datasets[0].data = data.suhu;
        averageChart.data.datasets[1].data = data.kelembapan;
        averageChart.data.datasets[2].data = data.asap;
        averageChart.update();
    }

    loadAverageChart();
    setInterval(loadAverageChart, 60000);
    </script>
    @endpush
</x-app-layout>
