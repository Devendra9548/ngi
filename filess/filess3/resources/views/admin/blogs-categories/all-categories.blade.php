@extends('templates.admin.cms')
@section('title', 'Blog Categories')

@section('body')
<div class="modal fade" id="seoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Category SEO</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"><div id="getformdata">Loading...</div></div>
        </div>
    </div>
</div>

<div class="cardx">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><h2 class="mb-0">All Categories</h2><div class="text-muted">{{ $cats->count() }} categories</div></div>
        <a href="{{ route('add-blog-category') }}" class="btn btn-brand"><i class="fa-solid fa-plus"></i> Add Category</a>
    </div>

    <div class="table-responsive">
        <table class="tbl">
            <thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Parent</th><th>Blogs</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($cats as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td class="fw-semibold">{{ $c->bcname }}</td>
                    <td class="text-muted small">{{ $c->bcslug }}</td>
                    <td>{{ $c->bccategory ? ($names[$c->bccategory] ?? '—') : '—' }}</td>
                    <td><span class="pill">{{ $counts[$c->id] ?? 0 }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="#" class="btn btn-sm btn-secondary seotag" data-id="{{ $c->id }}" data-bs-toggle="modal" data-bs-target="#seoModal"><i class="fa-brands fa-searchengin"></i> SEO</a>
                        <a href="{{ route('edit-blog-category', $c->id) }}" class="btn btn-sm btn-warning text-white" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form method="POST" action="{{ route('delete-blog-category', $c->id) }}" class="d-inline"
                              onsubmit="return confirm('Ye category delete hogi. Pakka?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Abhi koi category nahi hai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('customjs')
<script>
    $(document).on('click', '.seotag', function (e) {
        e.preventDefault();
        $('#getformdata').html('Loading...');
        $.get('/admin/post-cat-seo/' + $(this).data('id'), function (html) { $('#getformdata').html(html); })
         .fail(function () { $('#getformdata').html('<div class="text-danger">SEO form load nahi hua.</div>'); });
    });
</script>
@endsection
