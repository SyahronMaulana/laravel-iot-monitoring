# URECEL Foam Monitoring Center API

Base URL untuk Laravel lokal: `http://localhost:8000/api`.

## POST `/api/sensor`

Digunakan ESP32 Master untuk mengirim data node. Jika `node_id` belum ada, sistem otomatis membuat node baru.

```json
{
  "node_id": "FOAM-001",
  "suhu": 30.5,
  "kelembapan": 65,
  "asap": 450,
  "status": "online"
}
```

Response:

```json
{ "success": true }
```

## GET `/api/control`

Mengambil status relay terbaru.

```json
{
  "blower": 1,
  "sirine": 0
}
```

## GET `/api/command`

Mengambil command pending paling lama.

```json
{
  "command_id": 1,
  "node_id": "FOAM-001",
  "command": "restart"
}
```

Jika kosong:

```json
{ "command": null }
```

## POST `/api/command/complete`

Menandai command selesai dibaca/dijalankan oleh ESP32 Master.

```json
{
  "command_id": 1
}
```

Response:

```json
{ "success": true }
```
