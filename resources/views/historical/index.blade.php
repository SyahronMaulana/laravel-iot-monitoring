<x-app-layout>
    <div class="d-flex justify-content-between align-items-end gap-3 mb-3">
        <div><h1 class="h3 mb-1">Grafik Perbandingan Node</h1><div class="muted">Pilih beberapa node untuk membandingkan suhu, kelembapan, dan asap.</div></div>
        <select id="range" class="form-select" style="width:160px"><option value="24h">24 Jam</option><option value="7d">7 Hari</option><option value="30d">30 Hari</option><option value="1y">1 Tahun</option></select>
    </div>
    <div class="row g-3">
        <div class="col-lg-3">
            <div class="panel p-3">
                @foreach($nodes as $node)
                    <label class="d-block mb-2"><input class="form-check-input node-check me-2" type="checkbox" value="{{ $node->id }}" @checked($loop->index < 3)> {{ $node->node_id }}</label>
                @endforeach
            </div>
        </div>
        <div class="col-lg-9"><div class="panel p-3"><canvas id="compareChart" height="150"></canvas></div></div>
    </div>
    @push('scripts')
    <script>
    const colors = ['#20c997', '#ffc107', '#ff4d5f', '#5dade2', '#b780ff', '#f78c6c'];
    const compareChart = new Chart(document.getElementById('compareChart'), { type: 'line', data: { labels: [], datasets: [] }, options: { plugins: { legend: { labels: { color: '#e7edf4' } } }, scales: { x: { ticks: { color: '#91a0af' } }, y: { ticks: { color: '#91a0af' } } } } });
    async function loadCompare() {
        const ids = [...document.querySelectorAll('.node-check:checked')].map(el => el.value).join(',');
        const res = await fetch(`{{ route('historical.compare') }}?nodes=${ids}&range=${document.getElementById('range').value}`);
        const data = await res.json();
        compareChart.data.labels = data.series[0]?.labels ?? [];
        compareChart.data.datasets = data.series.map((series, i) => ({ label: `${series.name} Suhu`, data: series.suhu, borderColor: colors[i % colors.length], tension: .25 }));
        compareChart.update();
    }
    document.querySelectorAll('.node-check').forEach(el => el.addEventListener('change', loadCompare));
    document.getElementById('range').addEventListener('change', loadCompare);
    loadCompare();
    </script>
    @endpush
</x-app-layout>
