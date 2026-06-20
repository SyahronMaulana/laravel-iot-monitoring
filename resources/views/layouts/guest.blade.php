<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'URECEL Foam Monitoring Center') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: #0c1117; color: #e7edf4; display: grid; place-items: center; font-family: Inter, system-ui, sans-serif; }
        .auth-panel { width: min(460px, calc(100vw - 32px)); background: #151c24; border: 1px solid #2e3b4a; border-radius: 8px; padding: 28px; }
        a { color: #20c997; }
        .text-gray-600, .text-gray-900, .text-gray-700 { color: #c7d0d9 !important; }
        .form-input, input[type=email], input[type=password], input[type=text] { display: block; width: 100%; background: #0f151d; border: 1px solid #2e3b4a; color: #e7edf4; border-radius: 6px; padding: 10px 12px; }
        .inline-flex, button[type=submit] { background: #20c997; border: 0; border-radius: 6px; padding: 10px 14px; color: #04110d; font-weight: 700; }
    </style>
</head>
<body>
    <div class="auth-panel">
        <div class="mb-4">
            <div class="fw-bold">URECEL FOAM MONITORING CENTER</div>
            <div class="text-secondary small">Industrial IoT Monitoring & Control</div>
        </div>
        {{ $slot }}
    </div>
</body>
</html>
