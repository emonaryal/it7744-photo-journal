@props(['post', 'full' => false])

<article class="panel">
    @if($post->image)
        <img
            src="{{ Storage::disk('public')->url($post->image) }}"
            alt="{{ $post->title }}"
            loading="lazy"
            class="{{ $full ? 'full-photo' : 'gallery-photo' }} mb-4 {{ ['none' => 'photo-original', 'grayscale' => 'photo-grayscale', 'sepia' => 'photo-sepia'][$post->filter] ?? 'photo-original' }}"
        >
    @endif

    @if($full)
        <h1 class="break-words text-2xl font-bold">{{ $post->title }}</h1>
    @else
        <h3 class="text-lg font-bold">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        </h3>
    @endif

    <p class="mt-2 text-sm text-slate-600">
        Published
        <time datetime="{{ $post->created_at->toIso8601String() }}">
            {{ $post->created_at->diffForHumans() }}
        </time>
        by
        <a class="link" href="{{ route('posts.user', $post->user) }}">
            {{ $post->user->username }}
        </a>
    </p>

    @if($full)
        <p class="mt-4 whitespace-pre-line text-slate-700">{{ $post->body }}</p>
    @else
        <p class="mt-4 text-slate-700">
            {{ \Illuminate\Support\Str::words($post->body, 25) }}
        </p>

        <a
            href="{{ route('posts.show', $post) }}"
            aria-label="Read more: {{ $post->title }}"
            class="link mt-4 inline-block"
        >
            Read more
        </a>
    @endif
</article>