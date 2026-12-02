{{-- vars: $name (input name), $f (field def), $value --}}
<div class="fld">
    <label class="form-label">{{ $f['label'] }}</label>

    @if($f['type'] === 'image')
        @if($value)
            <img src="{{ $value }}" alt="" class="thumb">
        @else
            <img src="" alt="" class="thumb" style="display:none" onload="this.style.display='block'">
        @endif
        <input type="file" name="{{ $name }}" class="form-control" accept="image/*">
        <div class="hint">{{ $f['hint'] ?? 'jpg, png, webp, svg - max 5 MB. Khali chhodo to purani image rahegi.' }}</div>

    @elseif($f['type'] === 'video')
        @if($value)
            <video src="{{ $value }}" class="thumb" style="width:200px;height:110px" muted controls preload="metadata"></video>
        @endif
        <input type="file" name="{{ $name }}" class="form-control" accept="video/mp4,video/webm">
        <div class="hint">mp4 / webm - max 50 MB. Khali chhodo to purana video rahega.</div>

    @elseif($f['type'] === 'textarea')
        <textarea name="{{ $name }}" rows="3" class="form-control">{{ $value }}</textarea>

    @elseif($f['type'] === 'html')
        <textarea name="{{ $name }}" rows="4" class="form-control">{{ $value }}</textarea>
        <div class="hint">Bold ke liye &lt;strong&gt;text&lt;/strong&gt; use kar sakte ho. Allowed: strong, b, em, i, u, br, a, span.</div>

    @elseif($f['type'] === 'richhtml')
        <textarea name="{{ $name }}" rows="9" class="form-control" style="font-family:ui-monospace,Menlo,monospace;font-size:12.5px">{{ $value }}</textarea>
        <div class="hint">HTML allowed: &lt;p&gt; &lt;ul&gt;&lt;li&gt; &lt;table&gt; &lt;b&gt; &lt;i&gt; &lt;a&gt; &lt;br&gt; &lt;h3&gt;.</div>

    @elseif($f['type'] === 'number')
        <input type="number" name="{{ $name }}" value="{{ $value }}" class="form-control" min="0">

    @elseif($f['type'] === 'url')
        <input type="text" name="{{ $name }}" value="{{ $value }}" class="form-control" placeholder="https://... ya /about ya #">

    @else
        <input type="text" name="{{ $name }}" value="{{ $value }}" class="form-control">
        @if(!empty($f['hint']))<div class="hint">{{ $f['hint'] }}</div>@endif
    @endif
</div>
