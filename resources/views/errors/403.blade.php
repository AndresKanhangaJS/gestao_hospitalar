<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acesso negado</title>
    <style>
        body{font-family:system-ui,sans-serif;background:#f3f6f9;display:flex;min-height:100vh;align-items:center;justify-content:center;margin:0}
        .box{background:#fff;padding:2.5rem;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.08);text-align:center;max-width:420px}
        h1{font-size:4rem;margin:0;color:#dc3545} p{color:#555} a{color:#0d6efd}
    </style>
</head>
<body>
    <div class="box">
        <h1>403</h1>
        <h3>Acesso negado</h3>
        <p>{{ $message ?? 'Não tem permissão para aceder a este recurso.' }}</p>
        <a href="{{ url('/') }}">Voltar ao início</a>
    </div>
</body>
</html>
