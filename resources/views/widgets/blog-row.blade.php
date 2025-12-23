@foreach ($blogs as $blog)
<article class="t-news">
    <div class="img-hover">
        <div>
            <a href="/ai-viet/{{ $blog->id }}-{{ $blog->slug }}.html">
                <figure>
                    <img src="{{ $blog->image }}" alt="{{ $blog->headline }}" class="loaded">
                </figure>
            </a>
        </div>
    </div>
    <a class="nw"
        href="/bai-viet/{{ (!empty($blog->category->parent)) ? $blog->category->parent->slug : "" }}/{{ $blog->category->slug }}">
        {{ $blog->category->name }}
    </a>
    <a href="/bai-viet/{{ $blog->id }}-{{ $blog->slug }}.html" class="title">
        <h3>{{ $blog->headline }}</h3>
    </a>
    <span class="date">Ngày {{ $blog->created_at->format('d-m-Y') }}</span>
    <p>{!! $blog->description !!}</p>
</article>
@endforeach