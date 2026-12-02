<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Lendly')</title>
<style>
:root{--ink:#1c2a2a;--mute:#64767a;--line:#dde6e6;--brand:#0e7490;--bg:#f2f6f7;--ok:#15803d;--bad:#b91c1c}
*{box-sizing:border-box}body{margin:0;font-family:system-ui,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink)}
.wrap{max-width:900px;margin:0 auto;padding:20px}nav{display:flex;align-items:center;margin-bottom:18px}nav a{font-size:22px;font-weight:800;color:var(--ink);text-decoration:none}
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}.card,.panel{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px;margin-bottom:14px}.cards .card{margin:0}
.card span{display:block;color:var(--mute);font-size:13px}.card b{font-size:24px}.bad{color:var(--bad)}.ok{color:var(--ok)}
table{width:100%;border-collapse:collapse;font-size:14px}th{text-align:left;font-size:12px;text-transform:uppercase;color:var(--mute);padding:8px;border-bottom:1px solid var(--line)}td{padding:10px 8px;border-bottom:1px solid var(--line)}td a{color:var(--brand);font-weight:600}
.pill{padding:3px 9px;border-radius:99px;font-size:12px;font-weight:600;background:#e5e7eb}.pill.out{background:#fef3c7;color:#92400e}.pill.late{background:#fee2e2;color:var(--bad)}.pill.in{background:#dcfce7;color:#166534}
.tabs{display:flex;gap:8px;margin-bottom:12px;flex-wrap:wrap}.tabs a{padding:6px 12px;border-radius:99px;background:#fff;border:1px solid var(--line);text-decoration:none;color:var(--ink);font-size:14px}.tabs a.on{background:var(--brand);color:#fff}
label{display:block;font-size:13px;color:var(--mute);margin:8px 0 4px}input,select{width:100%;padding:9px 10px;border:1px solid var(--line);border-radius:8px;font:inherit}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;align-items:end}.btn{background:var(--brand);color:#fff;border:0;border-radius:8px;padding:10px 14px;font-weight:600;cursor:pointer;font-size:14px}
.flash{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:12px}.errors{background:#fee2e2;color:var(--bad);padding:10px 14px 10px 30px;border-radius:8px;margin-bottom:12px}
h2{margin:0 0 10px;font-size:16px}.mute{color:var(--mute)}
@media(max-width:700px){.cards{grid-template-columns:repeat(2,1fr)}.grid{grid-template-columns:1fr 1fr}.panel{overflow-x:auto}}
</style>
</head>
<body><div class="wrap">
<nav><a href="{{ route('items.index') }}">Lendly</a></nav>
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
@if($errors->any())<ul class="errors">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
@yield('content')
</div></body></html>
