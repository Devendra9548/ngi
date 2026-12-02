@extends('templates.admin.cms')
@section('title', 'All Blogs')

@section('body')
<div class="cardx">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <form method="GET" action="{{ route('all-blogs') }}" class="d-flex gap-2 flex-grow-1" style="max-width:520px">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Title, short text ya category se search...">
            <button class="btn btn-brand">Search</button>
            @if($search)<a href="{{ route('all-blogs') }}" class="btn btn-outline-secondary">Clear</a>@endif
        </form>
        <a href="{{ route('add-blog') }}" class="btn btn-brand"><i class="fa-solid fa-plus"></i> Add Blog</a>
    </div>

    <div class="table-responsive">
        <table class="tbl">
            <thead>
                <tr><th>#</th><th>Image</th><th>Title</th><th>Category</th><th>Date</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($blogs as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>
                        @if($b->file)
                            <img class="bt" src="/blogs/{{ $b->file }}" alt="" onerror="this.style.visibility='hidden'">
                        @else
                            <span class="text-muted small">No image</span>
                        @endif
                    </td>
                    <td style="max-width:360px">
                        <div class="fw-semibold">{{ $b->title }}</div>
                        <div class="text-muted small">/blog/{{ $b->slug ?: '— slug missing —' }}</div>
                    </td>
                    <td>@if($b->blogCategory)<span class="pill">{{ $b->blogCategory->bcname }}</span>@else<span class="text-muted small">—</span>@endif</td>
                    <td class="text-muted small">{{ optional($b->created_at)->format('j M, Y') }}</td>
                    <td class="text-end text-nowrap">
                        @if($b->slug)
                        <a href="/blog/{{ $b->slug }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Website par dekho"><i class="fa-solid fa-up-right-from-square"></i></a>
                        @endif
                        <a href="{{ route('edit-blog', $b->id) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('delete-blog', $b->id) }}" class="d-inline"
                              onsubmit="return confirm('Ye blog permanently delete hoga. Pakka?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Koi blog nahi mila.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $blogs->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
