<x-app-layout>
    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $node->nama_node }}</h1>
            <div class="muted">{{ $node->node_id }} · {{ $node->lokasi }}</div>
        </div>
        @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('nodes.restart', $node) }}">@csrf <button class="btn btn-danger"><i class="bi bi-arrow-clockwise me-1"></i> Restart Node</button></form>
        @endif
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="metric"><small>Status</small><div class="h4 text-uppercase">{{ $node->computedStatus() }}</div></div></div>
        <div class="col-md-3"><div class="metric"><small>Sensor Suhu</small><div class="h4">{{ $node->deviceStatus?->suhu ?? 0 }} C</div></div></div>
        <div class="col-md-3"><div class="metric"><small>Sensor Kelembapan</small><div class="h4">{{ $node->deviceStatus?->kelembapan ?? 0 }}%</div></div></div>
        <div class="col-md-3"><div class="metric"><small>Sensor Asap/Gas</small><div class="h4">{{ $node->deviceStatus?->asap ?? 0 }}</div></div></div>
    </div>

    <div class="panel p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Grafik Historis</h2>
            <select id="range" class="form-select" style="width:160px">
                <option value="24h">24 Jam</option>
                <option value="7d">7 Hari</option>
                <option value="30d">30 Hari</option>
                <option value="1y">1 Tahun</option>
            </select>
        </div>
        <canvas id="nodeChart" height="120"></canvas>
    </div>

    <div class="panel p-3">
        <h2 class="h5">Riwayat Data</h2>
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Waktu</th><th>Suhu</th><th>Kelembapan</th><th>Asap</th></tr></thead>
                <tbody>
                @foreach($node->logs()->latest('created_at')->limit(80)->get() as $log)
                    <tr><td>{{ $log->created_at }}</td><td>{{ $log->suhu }}</td><td>{{ $log->kelembapan }}</td><td>{{ $log->asap }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
    const chart = new Chart(document.getElementById('nodeChart'), {
        type: 'line',
        data: { labels: [], datasets: [
            { label: 'Suhu', data: [], borderColor: '#ff4d5f', tension: .25 },
            { label: 'Kelembapan', data: [], borderColor: '#20c997', tension: .25 },
            { label: 'Asap', data: [], borderColor: '#ffc107', tension: .25, yAxisID: 'y1' }
        ]},
        options: { responsive: true, interaction: { mode: 'index' }, plugins: { legend: { labels: { color: '#e7edf4' } } }, scales: { x: { ticks: { color: '#91a0af' } }, y: { ticks: { color: '#91a0af' } }, y1: { position: 'right', ticks: { color: '#91a0af' } } } }
    });
    async function loadChart() {
        const res = await fetch(`{{ route('nodes.chart', $node) }}?range=${document.getElementById('range').value}`);
        const data = await res.json();
        chart.data.labels = data.labels;
        chart.data.datasets[0].data = data.suhu;
        chart.data.datasets[1].data = data.kelembapan;
        chart.data.datasets[2].data = data.asap;
        chart.update();
    }
    document.getElementById('range').addEventListener('change', loadChart);
    loadChart();
    </script>
    @endpush
</x-app-layout>
