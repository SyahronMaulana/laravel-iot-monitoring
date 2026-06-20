<x-app-layout>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Control Room Dashboard</h1>
            <div class="muted">Realtime refresh setiap 2500 ms dari REST endpoint internal.</div>
        </div>
        <div class="d-flex gap-2">
            <input class="form-control" id="searchNode" placeholder="Cari nama, lokasi, status">
            <select class="form-select" id="statusFilter" style="max-width: 160px">
                <option value="all">Semua</option>
                <option value="online">Online</option>
                <option value="offline">Offline</option>
                <option value="warning">Warning</option>
                <option value="danger">Danger</option>
            </select>
            <button class="btn btn-outline-warning" id="alarmToggle"><i class="bi bi-volume-up"></i></button>
        </div>
    </div>

    <div class="row g-3 mb-4" id="summaryCards">
        @foreach(['total' => 'Total Node', 'online' => 'Online', 'offline' => 'Offline', 'warning' => 'Warning', 'danger' => 'Danger'] as $key => $label)
            <div class="col-6 col-xl">
                <div class="metric">
                    <small>{{ $label }}</small>
                    <div class="h2 mb-0" data-summary="{{ $key }}">0</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4" id="nodeGrid"></div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="panel p-3">
                <div class="d-flex justify-content-between mb-2">
                    <h2 class="h5 mb-0">Live Smoke/Gas Snapshot</h2>
                    <span class="muted">Top node by latest value</span>
                </div>
                <canvas id="smokeChart" height="110"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel p-3">
                <h2 class="h5">Alarm Terbaru</h2>
                <div class="vstack gap-2">
                    @forelse($recentAlarms as $alarm)
                        <div class="border-bottom border-secondary pb-2">
                            <span class="badge {{ $alarm->jenis_alarm === 'danger_smoke' ? 'badge-danger' : 'badge-warning' }}">{{ $alarm->jenis_alarm }}</span>
                            <div class="small mt-1">{{ $alarm->pesan }}</div>
                        </div>
                    @empty
                        <div class="muted">Belum ada alarm.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    const grid = document.getElementById('nodeGrid');
    const search = document.getElementById('searchNode');
    const filter = document.getElementById('statusFilter');
    let nodesCache = [];
    let alarmEnabled = true;
    const alarm = new Audio('data:audio/wav;base64,UklGRiQAAABXQVZFZm10IBAAAAABAAEAESsAACJWAAACABAAZGF0YQAAAAA=');
    const smokeChart = new Chart(document.getElementById('smokeChart'), {
        type: 'bar',
        data: { labels: [], datasets: [{ label: 'Asap/Gas', data: [], backgroundColor: '#ff4d5f' }] },
        options: { responsive: true, plugins: { legend: { labels: { color: '#e7edf4' } } }, scales: { x: { ticks: { color: '#91a0af' } }, y: { ticks: { color: '#91a0af' } } } }
    });

    document.getElementById('alarmToggle').addEventListener('click', () => {
        alarmEnabled = !alarmEnabled;
        document.getElementById('alarmToggle').classList.toggle('btn-outline-warning', alarmEnabled);
        document.getElementById('alarmToggle').classList.toggle('btn-outline-secondary', !alarmEnabled);
    });

    function render() {
        const q = search.value.toLowerCase();
        const status = filter.value;
        const visible = nodesCache.filter(node => {
            const text = `${node.nama_node} ${node.lokasi} ${node.status}`.toLowerCase();
            const statusMatch = status === 'all' || node.status === status || (status === 'online' && node.online);
            return text.includes(q) && statusMatch;
        });

        grid.innerHTML = visible.map(node => `
            <div class="col-sm-6 col-xl-3">
                <a class="node-card status-${node.status} d-block p-3 h-100" href="${node.detail_url}">
                    <div class="d-flex justify-content-between gap-2 mb-2">
                        <div><div class="fw-bold">${node.nama_node}</div><small class="muted">${node.lokasi ?? '-'}</small></div>
                        <span class="badge badge-${node.status} align-self-start">${node.status.toUpperCase()}</span>
                    </div>
                    <div class="row g-2 text-center">
                        <div class="col"><small class="muted">Suhu</small><div class="h5">${node.suhu} C</div></div>
                        <div class="col"><small class="muted">RH</small><div class="h5">${node.kelembapan}%</div></div>
                        <div class="col"><small class="muted">Asap</small><div class="h5">${node.asap}</div></div>
                    </div>
                    <small class="muted">Update: ${node.last_update}</small>
                </a>
            </div>`).join('');
    }

    async function loadDashboard() {
        const res = await fetch('{{ route('dashboard.data') }}');
        const data = await res.json();
        nodesCache = data.nodes;
        Object.entries(data.summary).forEach(([key, value]) => document.querySelector(`[data-summary="${key}"]`).textContent = value);
        smokeChart.data.labels = data.nodes.slice().sort((a, b) => b.asap - a.asap).slice(0, 12).map(n => n.node_id);
        smokeChart.data.datasets[0].data = data.nodes.slice().sort((a, b) => b.asap - a.asap).slice(0, 12).map(n => n.asap);
        smokeChart.update();
        if (alarmEnabled && data.summary.danger > 0) alarm.play().catch(() => {});
        render();
    }
    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    loadDashboard();
    setInterval(loadDashboard, 2500);
    </script>
    @endpush
</x-app-layout>
