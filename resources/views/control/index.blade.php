<x-app-layout>
    <h1 class="h3 mb-3">Control Relay</h1>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="panel p-4">
                <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Blower</h2><span id="blowerLabel" class="badge"></span></div>
                <button id="blowerBtn" class="btn w-100 btn-lg"></button>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel p-4">
                <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Sirine</h2><span id="sirineLabel" class="badge"></span></div>
                <button id="sirineBtn" class="btn w-100 btn-lg"></button>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    let relay = { blower: false, sirine: false };
    function paint() {
        [['blower', 'Blower'], ['sirine', 'Sirine']].forEach(([key, label]) => {
            const on = !!relay[key];
            document.getElementById(`${key}Label`).className = `badge ${on ? 'text-bg-success' : 'text-bg-secondary'}`;
            document.getElementById(`${key}Label`).textContent = on ? 'ON' : 'OFF';
            document.getElementById(`${key}Btn`).className = `btn w-100 btn-lg ${on ? 'btn-outline-danger' : 'btn-outline-success'}`;
            document.getElementById(`${key}Btn`).textContent = `${label} ${on ? 'OFF' : 'ON'}`;
        });
    }
    async function sync() { relay = await (await fetch('{{ route('control.status') }}')).json(); paint(); }
    async function update(next) {
        relay = await (await fetch('{{ route('control.update') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify(next) })).json();
        paint();
    }
    document.getElementById('blowerBtn').onclick = () => update({ blower: !relay.blower, sirine: relay.sirine });
    document.getElementById('sirineBtn').onclick = () => update({ blower: relay.blower, sirine: !relay.sirine });
    sync(); setInterval(sync, 2500);
    </script>
    @endpush
</x-app-layout>
