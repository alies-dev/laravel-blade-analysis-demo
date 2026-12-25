<h1>Posts</h1>

<p>Results for {!! $search !!}</p>

@foreach ($posts as $post)
    <article>
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->excerp() }}</p>

        @if ($post->status === \App\Enums\PostStatus::Publishd)
            <span>Live</span>
        @endif
    </article>
@endforeach
