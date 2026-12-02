{{-- vars: $blog (null for add), $categories --}}
@php $b = $blog ?? null; @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="cardx">
            <div class="mb-3">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $b->title ?? '') }}" class="form-control form-control-lg" placeholder="Blog ka title..." required>
            </div>
            <div class="mb-3">
                <label class="form-label">Short description <span class="text-muted fw-normal">(blog card par dikhta hai, max 255)</span></label>
                <textarea name="shortdesc" rows="2" maxlength="255" class="form-control" id="shortdesc">{{ old('shortdesc', $b->shortdesc ?? '') }}</textarea>
                <div class="hint"><span id="sdcount">0</span>/255</div>
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea id="div_editor1" name="description">{{ old('description', $b->description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cardx">
            <button type="submit" class="btn btn-brand w-100 py-2"><i class="fa-solid fa-floppy-disk"></i> {{ $b ? 'Update Blog' : 'Publish Blog' }}</button>
            <a href="{{ route('all-blogs') }}" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </div>

        <div class="cardx">
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">— No category —</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ (string) old('category', $b->category ?? '') === (string) $c->id ? 'selected' : '' }}>{{ $c->bcname }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Slug (URL)</label>
                <input type="text" name="slug" value="{{ old('slug', $b->slug ?? '') }}" class="form-control" placeholder="khali = title se auto">
                <div class="hint">{{ url('/blog') }}/<b>slug</b>@if($b) &nbsp;- slug badlne se purana link band ho jayega.@endif</div>
            </div>
        </div>

        <div class="cardx fld">
            <label class="form-label">Feature image</label>
            @if($b && $b->file)
                <img src="/blogs/{{ $b->file }}" alt="" class="thumb" style="width:100%;height:auto;max-height:200px">
            @else
                <img src="" alt="" class="thumb" style="width:100%;height:auto;max-height:200px;display:none" onload="this.style.display='block'">
            @endif
            <input type="file" name="file" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div class="hint">1024 x 576 (16:9) recommended - jpg, png, webp - max 5 MB.@if($b) Khali chhodo to purani image rahegi.@endif</div>
        </div>
    </div>
</div>
