@extends('templates.admin.cms')
@section('title', $def['label'])

@section('body')
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="{{ route('homecms.index', ['page' => $pageKey]) }}" class="text-decoration-none"><i class="fa-solid fa-arrow-left"></i> {{ $page['label'] }} - all sections</a>
    <a href="{{ $page['url'] }}" target="_blank" class="text-decoration-none">Website par dekho <i class="fa-solid fa-up-right-from-square"></i></a>
</div>

@if(count($page['sections']) > 1)
<ul class="nav nav-pills mb-3 gap-1 flex-wrap">
    @foreach($page['sections'] as $sk)
        <li class="nav-item"><a class="nav-link py-1 px-3 {{ $sk === $section ? 'active' : '' }}"
            style="font-size:13px;{{ $sk === $section ? 'background:var(--brand)' : 'background:#fff;color:#334155;border:1px solid var(--line)' }}"
            href="{{ route('homecms.edit', $sk) }}">{{ config('home_cms.sections.'.$sk.'.label') }}</a></li>
    @endforeach
</ul>
@endif

{{-- ============ single fields ============ --}}
@if(!empty($def['fields']))
<form method="POST" action="{{ route('homecms.content', $section) }}" enctype="multipart/form-data" class="cardx">
    @csrf
    <h2>{{ $def['label'] }}</h2>
    <div class="sub">{{ $def['desc'] }}</div>

    <div class="row g-3">
        @foreach($def['fields'] as $key => $f)
            @php $isFile = in_array($f['type'], ['image', 'video']); @endphp
            <div class="{{ in_array($f['type'], ['textarea', 'html']) ? 'col-12' : 'col-md-6' }}">
                @include('admin.home._field', [
                    'name'  => $isFile ? "files[$key]" : "fields[$key]",
                    'f'     => $f,
                    'value' => $values[$key] ?? '',
                ])
            </div>
        @endforeach
    </div>

    <button class="btn btn-brand mt-4"><i class="fa-solid fa-floppy-disk"></i> Save changes</button>
</form>
@endif

{{-- ============ repeatable groups ============ --}}
@foreach($def['groups'] ?? [] as $gk => $g)
<div class="cardx" id="group-{{ $gk }}">
    <h2>{{ $g['label'] }}s <span class="badge-soft">{{ $groups[$gk]->count() }}{{ isset($g['max']) ? ' / ' . $g['max'] : '' }}</span></h2>
    <div class="sub">Order number chhota = pehle dikhega. "Show" band karoge to item website se hide ho jayega.</div>

    @foreach($groups[$gk] as $item)
        <div class="item {{ $item->is_active ? '' : 'off' }}">
            <div class="item-no">#{{ $loop->iteration }} {{ $item->is_active ? '' : '(hidden)' }}</div>

            <form method="POST" action="{{ route('homecms.item.update', $item->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    @foreach($g['fields'] as $col => $f)
                        <div class="{{ in_array($f['type'], ['textarea', 'html']) ? 'col-12' : 'col-md-6' }}">
                            @include('admin.home._field', ['name' => $col, 'f' => $f, 'value' => $item->field($col)])
                        </div>
                    @endforeach
                    <div class="col-6 col-md-2">
                        <label class="form-label">Order</label>
                        <input type="number" name="sort_order" value="{{ $item->sort_order }}" class="form-control" min="0">
                    </div>
                    <div class="col-6 col-md-2 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="act{{ $item->id }}">Show</label>
                        </div>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-brand btn-sm"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    <button type="submit" form="del{{ $item->id }}" class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Ye item delete karna hai?')"><i class="fa-solid fa-trash"></i> Delete</button>
                </div>
            </form>
            <form id="del{{ $item->id }}" method="POST" action="{{ route('homecms.item.delete', $item->id) }}">@csrf @method('DELETE')</form>
        </div>
    @endforeach

    @if(!empty($g['bulk']))
    <form method="POST" action="{{ route('homecms.item.bulk', [$section, $gk]) }}" enctype="multipart/form-data" class="item" style="background:#eff6ff;border-color:#bfdbfe">
        @csrf
        <div class="fw-bold mb-2"><i class="fa-solid fa-cloud-arrow-up"></i> Bulk upload (ek saath bahut saari photos)</div>
        <div class="row g-2 align-items-end">
            <div class="col-md-6"><input type="file" name="images[]" multiple required accept="image/*" class="form-control"></div>
            <div class="col-md-4"><input type="text" name="category" class="form-control" placeholder="Category (optional)"></div>
            <div class="col-md-2"><button class="btn btn-brand w-100">Upload</button></div>
        </div>
        <div class="hint">Ek baar me max 20-50 images (PHP limit max_file_uploads dekho). Har image max 5 MB.</div>
    </form>
    @endif

    @if(!isset($g['max']) || $groups[$gk]->count() < $g['max'])
    <details class="addbox">
        <summary><i class="fa-solid fa-plus"></i> Add new {{ strtolower($g['label']) }}</summary>
        <form method="POST" action="{{ route('homecms.item.store', [$section, $gk]) }}" enctype="multipart/form-data" class="mt-3">
            @csrf
            <div class="row g-3">
                @foreach($g['fields'] as $col => $f)
                    <div class="{{ in_array($f['type'], ['textarea', 'html']) ? 'col-12' : 'col-md-6' }}">
                        @include('admin.home._field', ['name' => $col, 'f' => $f, 'value' => ''])
                    </div>
                @endforeach
            </div>
            <button class="btn btn-brand mt-3"><i class="fa-solid fa-plus"></i> Add</button>
        </form>
    </details>
    @endif
</div>
@endforeach
@endsection
