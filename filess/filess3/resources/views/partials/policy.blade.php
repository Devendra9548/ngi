{{-- vars: $key = 'privacy' | 'terms' --}}
<main>
    <div class="container-fluid my-5">
        <div class="card summary">
            <h2>{{ $cms->get($key, 'summary_title', 'In short') }}</h2>
            {!! $cms->get($key, 'summary') !!}
        </div>

        @php $policySections = $cms->items($key . '.sections'); @endphp
        <nav class="card toc" aria-label="Contents">
            <h2>{{ $cms->get($key, 'toc_title', 'Contents') }}</h2>
            <ol>
                @foreach($policySections as $s)
                <li><a href="#{{ $s->subtitle ?: 'sec-' . $loop->iteration }}">{{ $s->title }}</a></li>
                @endforeach
            </ol>
        </nav>

        @foreach($policySections as $s)
        <section class="card" id="{{ $s->subtitle ?: 'sec-' . $loop->iteration }}">
            <h2><span class="n">{{ $loop->iteration }}.</span>{{ $s->title }}</h2>
            {!! $s->description !!}
        </section>
        @endforeach

        @if($cms->get($key, 'note'))
        <p class="note">{{ $cms->get($key, 'note') }}</p>
        @endif
    </div>
</main>
