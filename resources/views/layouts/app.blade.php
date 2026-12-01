<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'ServisGadget')</title>
    <style>
        :root{--bg:#f8fafc;--nav:#1e293b;--nav2:#0f172a;--card:#fff;--line:#e2e8f0;--text:#0f172a;--muted:#64748b;--blue:#2563eb;--red:#dc2626;--yellow:#ca8a04;--green:#16a34a;color-scheme:light;box-sizing:border-box}
        *,*::before,*::after{box-sizing:inherit}
        body{margin:0;background:var(--bg);color:var(--text);font:15px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
        aside{position:fixed;inset:0 auto 0 0;width:248px;background:var(--nav);color:#cbd5e1;display:flex;flex-direction:column;overflow-y:auto;z-index:20;transition:transform .2s;padding-top:env(safe-area-inset-top,0px)}
        .brand{display:flex;align-items:center;gap:10px;padding:18px 20px;color:#fff;font-weight:700;font-size:17px;border-bottom:1px solid #334155}
        .brand .brand-box{background:var(--blue);border-radius:9px;width:32px;height:32px;display:grid;place-items:center;overflow:hidden;flex:none}
        .brand .brand-box img{width:20px;height:20px;object-fit:contain}
        .me{display:flex;align-items:center;gap:10px;margin:14px 14px 6px;padding:10px 12px;background:var(--nav2);border-radius:10px;font-size:14px}
        .me .avatar{width:36px;height:36px;border-radius:50%;background:#334155;overflow:hidden;flex:none;border:1px solid #475569}
        .me .avatar img{width:100%;height:100%;object-fit:cover;display:block}
        .me small{display:block;color:#94a3b8;font-size:12px}
        .grp{padding:16px 22px 6px;font-size:12px;color:#94a3b8;letter-spacing:.04em}
        aside a{display:flex;align-items:center;gap:12px;margin:2px 12px;padding:9px 12px;border-radius:8px;color:#cbd5e1;text-decoration:none;font-size:14px}
        aside a:hover{background:#334155;color:#fff}
        aside a.on{background:var(--blue);color:#fff}
        aside a .nav-icon{width:18px;height:18px;object-fit:contain;flex:none}
        .main{margin-left:248px;min-height:100vh}
        .top{position:sticky;top:0;z-index:10;display:flex;align-items:center;gap:14px;background:#fff;border-bottom:1px solid var(--line);padding:12px 24px;padding-top:calc(12px + env(safe-area-inset-top,0px))}
        .top h3{margin:0;font-size:15px}
        .burger{display:none;background:none;border:1px solid var(--line);border-radius:8px;padding:6px 9px;cursor:pointer}
        .burger span{display:block;width:18px;height:2px;background:var(--text);margin:3px 0}
        .sp{flex:1}
        .pill{background:#dbeafe;color:#1d4ed8;font-weight:600;font-size:13px;border-radius:999px;padding:5px 12px}
        .out{background:none;border:1px solid var(--line);border-radius:8px;padding:6px 12px;cursor:pointer;color:var(--muted);font:inherit;font-size:14px}
        .out:hover{background:#f1f5f9}
        .wrap{padding:24px;max-width:1200px}
        .crumb{display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:18px}
        h1{font-size:24px;margin:0;font-weight:500}
        h1 b{font-weight:700}
        .bc{color:var(--muted);font-size:13px}
        .row{display:grid;gap:16px;margin-bottom:16px}
        .r2{grid-template-columns:repeat(2,1fr)}
        .r4{grid-template-columns:repeat(4,1fr)}
        .big{border-radius:14px;padding:20px 22px;color:#fff;position:relative;overflow:hidden}
        .big.a{background:var(--blue)}
        .big.b{background:var(--nav)}
        .big b{font-size:32px;display:block;line-height:1.2;position:relative;z-index:1}
        .big span{opacity:.85;position:relative;z-index:1}
        .big .big-img{position:absolute;right:18px;top:50%;transform:translateY(-50%);width:56px;height:56px;object-fit:contain;opacity:.28}
        .card{background:var(--card);border:1px solid var(--line);border-radius:12px}
        .card .hd{padding:14px 20px;border-bottom:1px solid var(--line);font-weight:600;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
        .card .bd{padding:20px}
        .mid{display:flex;align-items:center;justify-content:space-between;padding:16px 20px}
        .mid b{font-size:28px;display:block;line-height:1.2}
        .mid span{color:var(--muted);font-size:14px}
        .mid .mid-img{width:40px;height:40px;object-fit:contain}
        .mini{display:flex;align-items:center;gap:12px;padding:12px}
        .mini .mini-box{width:44px;height:44px;border-radius:10px;display:grid;place-items:center;flex:none}
        .mini .mini-box img{width:22px;height:22px;object-fit:contain}
        .mini span{display:block;font-size:13px;color:var(--muted)}
        .mini b{font-size:18px}
        .t-blue{background:#dbeafe}.t-yellow{background:#fef3c7}.t-green{background:#dcfce7}.t-red{background:#fee2e2}
        .scroll{overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:640px}
        th,td{text-align:left;padding:11px 16px;border-bottom:1px solid var(--line);font-size:14px;vertical-align:middle}
        th{background:#f8fafc;color:var(--muted);font-weight:600;font-size:13px}
        tr:last-child td{border-bottom:0}
        .rank{font-weight:700;color:var(--blue)}
        .dev small{display:block;color:var(--muted)}
        .score{display:flex;align-items:center;gap:8px;min-width:130px}
        .bar{flex:1;height:6px;background:var(--line);border-radius:3px;overflow:hidden}
        .bar i{display:block;height:100%;background:var(--blue)}
        .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
        .b-red{background:#fee2e2;color:#b91c1c}.b-yellow{background:#fef9c3;color:#854d0e}.b-green{background:#dcfce7;color:#166534}.b-blue{background:#dbeafe;color:#1d4ed8}
        .btn{display:inline-block;border:1px solid var(--line);background:#fff;color:var(--text);border-radius:8px;padding:5px 10px;font-size:13px;cursor:pointer;text-decoration:none}
        .btn:hover{background:#f1f5f9}
        .btn.ok{color:var(--green);border-color:#bbf7d0}.btn.del{color:var(--red);border-color:#fecaca}
        .btn.primary{background:var(--blue);border-color:var(--blue);color:#fff;font-size:14px;padding:8px 16px;font-weight:600}
        .btn.primary:hover{background:#1d4ed8}
        .acts{display:flex;gap:6px;flex-wrap:wrap}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        label{display:block;font-size:13px;font-weight:600;margin-bottom:4px}
        input,select,textarea{width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff;color:var(--text)}
        input:focus,select:focus,textarea:focus,button:focus-visible,a:focus-visible{outline:2px solid var(--blue);outline-offset:1px}
        .full{grid-column:1/-1}
        fieldset{border:1px solid var(--line);border-radius:10px;padding:12px 14px;margin:0}
        legend{font-size:13px;font-weight:600;padding:0 6px}
        .parts{display:grid;gap:8px}
        .part{display:grid;grid-template-columns:auto 1fr auto 70px;gap:10px;align-items:center;font-size:14px}
        .part input[type=checkbox]{width:auto}
        .part em{font-style:normal;color:var(--muted)}
        .total{display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding:14px 16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px}
        .total b{font-size:22px;color:var(--blue)}
        .low{color:var(--red);font-weight:700}
        tr.lowrow td{background:#fef2f2}
        .gap{margin-bottom:16px}
        .alert-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px}
        .alert-error{background:#fee2e2;color:#b91c1c;border:1px solid #fecaca;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px}
        .error{color:var(--red);font-size:12px;margin-top:4px}
        form.inline{display:inline}
        .pagination{display:flex;justify-content:center;align-items:center;gap:4px;margin-top:20px;flex-wrap:wrap}
        .pagination .pg-item{min-width:34px;height:34px;padding:0 10px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:500;color:var(--text);background:#fff;border:1px solid var(--line);border-radius:6px;text-decoration:none;transition:background-color .15s,border-color .15s;user-select:none}
        .pagination a.pg-item:hover{background:#f1f5f9;border-color:#94a3b8}
        .pagination .pg-item.active{background:var(--blue);border-color:var(--blue);color:#fff;cursor:default}
        .pagination .pg-item.disabled{color:#94a3b8;background:#f8fafc;border-color:var(--line);cursor:not-allowed}
        .pagination .pg-dots{padding:0 6px;color:var(--muted);font-size:13px}
        .scrim{display:none}
        .b-gray{background:#e2e8f0;color:#334155}
        .btn.info{color:var(--blue);border-color:#bfdbfe}
        @media(max-width:900px){.r4{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:820px){aside{transform:translateX(-100%)}body.open aside{transform:none}body.open .scrim{display:block;position:fixed;inset:0;background:#0f172a80;z-index:15}.main{margin-left:0}.burger{display:block}.wrap{padding:16px}.top{padding-left:16px;padding-right:16px}}
        @media(max-width:600px){.r2,.r4,.grid{grid-template-columns:1fr}.part{grid-template-columns:auto 1fr 70px}.part em{display:none}.pill{display:none}}
    </style>
</head>
<body>
    @include('partials.sidebar')
    <div class="scrim" onclick="document.body.classList.remove('open')"></div>

    <div class="main">
        @include('partials.topbar')

        <div class="wrap">
            @include('partials.alert')
            @yield('content')
        </div>
    </div>
</body>
</html>