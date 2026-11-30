@props(['post'])

<article class="rounded-xl border border-slate-200 bg-white p-6">
    <h3 class="text-lg font-bold">
        {{ $post->title }}
    </h3>

    <p class="mt-2 text-sm text-slate-600">
        Published
        <time datetime="{{ $post->created_at->toIso8601String() }}">
            {{ $post->created_at->diffForHumans() }}
        </time>
        by {{ $post->user->username }}
    </p>

    <p class="mt-4 text-slate-700">
        {{ \Illuminate\Support\Str::words($post->body, 25) }}
    </p>
</article>