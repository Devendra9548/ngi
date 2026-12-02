@extends('templates.admin.cms')
@section('title', 'Home Page Manager')

@section('body')
<div class="row g-3 mb-4">
    @foreach($stats as $label => $n)
        <div class="col-6 col-md-3"><div class="stat"><span class="text-muted">{{ $label }}</span><b>{{ $n }}</b></div></div>
    @endforeach
    <div class="col-6 col-md-3"><div class="stat"><span class="text-muted">Home sections</span><b>{{ count($sections) }}</b></div></div>
</div>

<div class="cardx" style="background:#f0fdf4;border-color:#bbf7d0">
    <h2><i class="fa-solid fa-lightbulb text-success"></i> Kaise kaam karta hai</h2>
    <div class="sub mb-0">Neeche kisi bhi section par click karo, text / image / video badlo aur <b>Save</b> dabao - website par turant change dikhega.
        Slides, cards, FAQs jaise repeat hone wale items ko add, delete, hide aur order bhi kar sakte ho.
        Meta title/description ke liye <a href="{{ route('page-seo') }}">Page SEO</a> use karo.</div>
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
