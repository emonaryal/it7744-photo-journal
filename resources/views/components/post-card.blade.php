@props(['post', 'full' => false])

<article class="rounded-xl border border-slate-200 bg-white p-6">
        @if ($post->image)
        <img
            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($post->image) }}"
            alt="{{ $post->title }}"
            loading="lazy"
            @class([
                'mb-4 w-full rounded-lg',
                'max-h-[36rem] object-contain' => $full,
                'h-56 object-cover' => ! $full,
                'grayscale' => $post->filter === 'grayscale',
                'sepia' => $post->filter === 'sepia',
            ])
        >
    @endif
    @if ($full)
        <h1 class="break-words text-2xl font-bold">
            {{ $post->title }}
        </h1>
    @else
        <h3 class="text-lg font-bold">
            <a
                href="{{ route('posts.show', $post) }}"
                class="hover:text-teal-700 hover:underline"
            >
                {{ $post->title }}
            </a>
        </h3>
    @endif

    <p class="mt-2 text-sm text-slate-600">
        Published
        <time datetime="{{ $post->created_at->toIso8601String() }}">
            {{ $post->created_at->diffForHumans() }}
        </time>
        by
        <a
            href="{{ route('posts.user', $post->user) }}"
            class="text-teal-700 underline"
        >
            {{ $post->user->username }}
        </a>
    </p>

    @if ($full)
        <p class="mt-4 whitespace-pre-line text-slate-700">{{ $post->body }}</p>
    @else
        <p class="mt-4 text-slate-700">
            {{ \Illuminate\Support\Str::words($post->body, 25) }}
        </p>

        <a
            href="{{ route('posts.show', $post) }}"
            aria-label="Read more: {{ $post->title }}"
            class="mt-4 inline-block font-medium text-teal-700 underline"
        >
            Read more
        </a>
    @endif
</article>