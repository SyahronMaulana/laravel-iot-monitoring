# Architecture

Alur sistem:

```text
Node Sensor ESP8266/ESP32
  -> ESP-NOW
  -> ESP32 Master
  -> HTTP REST API
  -> Laravel 12
  -> MySQL
```

Komponen utama:

- `nodes`: master data node, auto-register dari API.
- `sensor_logs`: histori sensor jangka panjang dengan index `node_id + created_at`.
- `device_statuses`: nilai terakhir untuk dashboard realtime.
- `relay_controls`: status blower dan sirine.
- `commands`: command restart node dengan status `pending/completed`.
- `alarm_logs`: alarm suhu dan asap/gas untuk dashboard.

Threshold:

- `NORMAL`: suhu `< 35` dan asap `< 1800`.
- `WARNING`: suhu `>= 35`.
- `DANGER`: asap `>= 1800`.
- `OFFLINE`: tidak ada update lebih dari 60 detik.
