{{-- vars: $cat (null for add), $parents --}}
@php $c = $cat ?? null; @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="cardx">
            <div class="mb-3">
                <label class="form-label">Category name <span class="text-danger">*</span></label>
                <input type="text" name="bcname" value="{{ old('bcname', $c->bcname ?? '') }}" class="form-control form-control-lg" required>
            </div>
            <div>
                <label class="form-label">Description</label>
                <textarea id="div_editor1" name="bcdescription">{{ old('bcdescription', $c->bcdescription ?? '') }}</textarea>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cardx">
            <button type="submit" class="btn btn-brand w-100 py-2"><i class="fa-solid fa-floppy-disk"></i> {{ $c ? 'Update Category' : 'Create Category' }}</button>
            <a href="{{ route('all-blogs-categories') }}" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </div>
        <div class="cardx">
            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="bcslug" value="{{ old('bcslug', $c->bcslug ?? '') }}" class="form-control" placeholder="khali = naam se auto">
            </div>
            <div>
                <label class="form-label">Parent category</label>
                <select name="bccategory" class="form-select">
                    <option value="">— None (top level) —</option>
                    @foreach($parents as $p)
                        <option value="{{ $p->id }}" {{ (string) old('bccategory', $c->bccategory ?? '') === (string) $p->id ? 'selected' : '' }}>{{ $p->bcname }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="cardx fld">
            <label class="form-label">Feature image</label>
            @if($c && $c->bcfile)
                <img src="/blogs/{{ $c->bcfile }}" alt="" class="thumb" style="width:100%;height:auto;max-height:200px">
            @else
                <img src="" alt="" class="thumb" style="width:100%;height:auto;max-height:200px;display:none" onload="this.style.display='block'">
            @endif
            <input type="file" name="bcfile" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div class="hint">jpg, png, webp - max 5 MB.@if($c) Khali chhodo to purani image rahegi.@endif</div>
        </div>
    </div>
</div>
