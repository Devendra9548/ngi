@extends('templates.admin.cms')
@section('title', 'Pages Manager')

@section('body')
<div class="row g-3 mb-4">
    @foreach($stats as $label => $n)
        <div class="col-6 col-md-3"><div class="stat"><span class="text-muted">{{ $label }}</span><b>{{ $n }}</b></div></div>
    @endforeach
    <div class="col-6 col-md-3"><div class="stat"><span class="text-muted">Pages</span><b>{{ count($pages) }}</b></div></div>
</div>

<ul class="nav nav-pills mb-4 gap-1 flex-wrap">
    @foreach($pages as $pk => $pv)
        <li class="nav-item">
            <a class="nav-link {{ $page === $pk ? 'active' : '' }}" style="{{ $page === $pk ? 'background:var(--brand)' : 'background:#fff;color:#334155;border:1px solid var(--line)' }}"
               href="{{ route('homecms.index', ['page' => $pk]) }}"><i class="fa-solid {{ $pv['icon'] }}"></i> {{ $pv['label'] }}</a>
        </li>
    @endforeach
</ul>

<div class="cardx d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:#f0fdf4;border-color:#bbf7d0">
    <div>
        <h2 class="mb-1">{{ $pages[$page]['label'] }}</h2>
        <div class="sub mb-0">Kisi section par click karo, text / image badlo aur Save dabao - website par turant change dikhega.
            Meta title / description ke liye <a href="{{ route('page-seo') }}">Page SEO</a>.</div>
    </div>
    <a href="{{ $pages[$page]['url'] }}" target="_blank" class="btn btn-sm btn-outline-success">Page dekho <i class="fa-solid fa-up-right-from-square"></i></a>
</div>

<div class="row g-3">
    @foreach($sections as $key => $s)
        <div class="col-md-6 col-xl-4">
            <a class="tile" href="{{ route('homecms.edit', $key) }}">
                <div class="ico"><i class="fa-solid {{ $s['icon'] }}"></i></div>
                <h3>{{ $s['label'] }}</h3>
                <p>{{ $s['desc'] }}</p>
                <span class="badge-soft">{{ count($s['fields']) }} fields</span>
                @if(!empty($itemCounts[$key]))
                    <span class="badge-soft">{{ $itemCounts[$key] }} items</span>
                @endif
                @if(!empty($updated[$key]))
                    <span class="badge-soft">Updated {{ \Carbon\Carbon::parse($updated[$key])->diffForHumans() }}</span>
                @endif
            </a>
        </div>
    @endforeach
</div>
@endsection
