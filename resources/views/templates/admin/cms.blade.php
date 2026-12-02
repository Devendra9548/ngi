<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - NextGen Impact Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root{--side:#0f172a;--side2:#1e293b;--brand:#16a34a;--brand2:#15803d;--bg:#f1f5f9;--card:#fff;--line:#e2e8f0;--text:#0f172a;--muted:#64748b}
        body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);font-size:14px}
        .sidebar{position:fixed;inset:0 auto 0 0;width:260px;background:var(--side);color:#cbd5e1;overflow-y:auto;padding:18px 14px;z-index:20}
        .sidebar .logo{background:#fff;border-radius:10px;padding:10px 14px;margin-bottom:18px;text-align:center}
        .sidebar .logo img{max-width:150px}
        .sidebar h6{font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;margin:18px 10px 6px}
        .sidebar a{display:flex;align-items:center;gap:10px;color:#cbd5e1;text-decoration:none;padding:8px 10px;border-radius:8px;font-weight:500}
        .sidebar a i{width:18px;text-align:center;color:#94a3b8}
        .sidebar a:hover{background:var(--side2);color:#fff}
        .sidebar a.active{background:var(--brand);color:#fff}
        .sidebar a.active i{color:#fff}
        .sidebar a.sub{font-size:13px;padding:6px 10px 6px 14px}
        .main{margin-left:260px;min-height:100vh}
        .topbar{background:#fff;border-bottom:1px solid var(--line);padding:12px 28px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:10}
        .topbar h1{font-size:18px;font-weight:700;margin:0}
        .content{padding:26px 28px;max-width:1200px}
        .cardx{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:22px}
        .cardx h2{font-size:16px;font-weight:700;margin:0 0 4px}
        .cardx .sub{color:var(--muted);margin-bottom:16px}
        .form-label{font-weight:600;font-size:13px;margin-bottom:4px}
        .form-control,.form-select{border-radius:8px;border-color:#cbd5e1;font-size:14px}
        .form-control:focus{border-color:var(--brand);box-shadow:0 0 0 3px #16a34a22}
        .hint{font-size:12px;color:var(--muted);margin-top:3px}
        .btn-brand{background:var(--brand);border:0;color:#fff;font-weight:600;border-radius:8px;padding:8px 18px}
        .btn-brand:hover{background:var(--brand2);color:#fff}
        .thumb{width:110px;height:70px;object-fit:contain;background:#f8fafc;border:1px solid var(--line);border-radius:8px;padding:2px;display:block;margin-bottom:6px}
        .tile{display:block;text-decoration:none;color:inherit;background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px;height:100%;transition:.15s}
        .tile:hover{border-color:var(--brand);box-shadow:0 6px 18px #0f172a14;transform:translateY(-2px);color:inherit}
        .tile .ico{width:42px;height:42px;border-radius:10px;background:#dcfce7;color:var(--brand2);display:grid;place-items:center;font-size:18px;margin-bottom:12px}
        .tile h3{font-size:15px;font-weight:700;margin:0 0 4px}
        .tile p{color:var(--muted);font-size:12.5px;margin:0 0 10px}
        .badge-soft{background:#f1f5f9;color:#475569;font-weight:600;border-radius:20px;padding:3px 10px;font-size:11.5px}
        .stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 20px}
        .stat b{font-size:26px;display:block}
        .item{border:1px solid var(--line);border-radius:12px;padding:16px;margin-bottom:14px;background:#fafcfb}
        .item.off{opacity:.6;background:#f8fafc}
        .item-no{font-size:12px;font-weight:700;color:var(--muted);margin-bottom:10px}
        details.addbox{border:2px dashed #bbf7d0;border-radius:12px;padding:14px;background:#f0fdf4}
        details.addbox summary{cursor:pointer;font-weight:700;color:var(--brand2)}
        .tbl{width:100%;border-collapse:collapse}.tbl th{font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:var(--muted);text-align:left;padding:10px 12px;border-bottom:1px solid var(--line)}.tbl td{padding:12px;border-bottom:1px solid var(--line);vertical-align:middle}.tbl tr:last-child td{border-bottom:0}
        .tbl img.bt{width:92px;height:56px;object-fit:cover;border-radius:8px;border:1px solid var(--line);background:#f1f5f9}
        .pill{display:inline-block;background:#dcfce7;color:var(--brand2);border-radius:20px;padding:2px 10px;font-size:12px;font-weight:600}
        @media(max-width:991px){.sidebar{position:static;width:auto}.main{margin-left:0}}
    </style>
    @yield('customcss')
</head>
<body>
@php
    $cmsPages = config('home_cms.pages');
    $curSection = request()->route('section');
    $curPage = request('page', 'home');
    if ($curSection) {
        foreach ($cmsPages as $pk => $pv) { if (in_array($curSection, $pv['sections'], true)) { $curPage = $pk; } }
    }
    $onCms = request()->routeIs('homecms.*');
@endphp
<aside class="sidebar">
    <div class="logo"><img src="/assets/imgs/NGI-Logo.webp" alt="NextGen Impact"></div>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Overview</a>

    <h6>Pages</h6>
    @foreach($cmsPages as $pk => $pv)
        <a href="{{ route('homecms.index', ['page' => $pk]) }}" class="{{ ($onCms && $curPage === $pk) ? 'active' : '' }}">
            <i class="fa-solid {{ $pv['icon'] }}"></i> {{ $pv['label'] }}
        </a>
    @endforeach

    <h6>Blogs</h6>
    <a href="{{ route('all-blogs') }}" class="{{ request()->routeIs('all-blogs', 'edit-blog') ? 'active' : '' }}"><i class="fa-solid fa-blog"></i> All Blogs</a>
    <a href="{{ route('add-blog') }}" class="{{ request()->routeIs('add-blog') ? 'active' : '' }}"><i class="fa-solid fa-plus"></i> Add Blog</a>
    <a href="{{ route('all-blogs-categories') }}" class="{{ request()->routeIs('all-blogs-categories', 'edit-blog-category') ? 'active' : '' }}"><i class="fa-solid fa-folder"></i> Categories</a>
    <a href="{{ route('add-blog-category') }}" class="{{ request()->routeIs('add-blog-category') ? 'active' : '' }}"><i class="fa-solid fa-folder-plus"></i> Add Category</a>

    <h6>Leads</h6>
    <a href="{{ route('all-contacts') }}"><i class="fa-solid fa-address-card"></i> Contacts</a>
    <a href="{{ route('all-affiliates') }}"><i class="fa-solid fa-envelope"></i> Messages</a>

    <h6>Settings</h6>
    <a href="{{ route('page-seo') }}"><i class="fa-solid fa-magnifying-glass-chart"></i> Page SEO</a>
    <a href="{{ route('global-seo') }}"><i class="fa-solid fa-code"></i> Global SEO</a>
    <a href="{{ route('admin-info') }}"><i class="fa-solid fa-circle-user"></i> Admin Info</a>
</aside>

<div class="main">
    <div class="topbar">
        <h1>@yield('title')</h1>
        <div class="d-flex gap-2">
            <a href="/" target="_blank" class="btn btn-sm btn-outline-primary">View Website <i class="fa-solid fa-up-right-from-square"></i></a>
            <a href="{{ route('logout') }}" class="btn btn-sm btn-dark" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </div>

    <div class="content">
        @if(session('ok'))
            <div class="alert alert-success py-2"><i class="fa-solid fa-circle-check"></i> {{ session('ok') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger py-2">
                <b>Kuch galat hai:</b>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('body')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // live preview jab nayi image/video choose karo
    document.addEventListener('change', function (e) {
        var el = e.target;
        if (el.type !== 'file' || !el.files[0]) return;
        var img = el.closest('.fld').querySelector('img.thumb');
        if (img) img.src = URL.createObjectURL(el.files[0]);
    });
</script>
@yield('customjs')
</body>
</html>
