@props([
    'endpoint',
    'heading' => 'Latest Images',
    'private' => false
])

<section
    class="mt-10"
    x-data="gallery(@js($endpoint), @js($private))"
    @photo-published.window="load(1)"
    :aria-busy="loading"
    aria-label="{{ $heading }}"
>
    <h2 class="text-2xl font-bold">{{ $heading }}</h2>

    <p
        class="mt-2 text-slate-600"
        x-show="!loading"
        x-text="total + ' photos'"
    ></p>

    <p role="status" class="mt-4" x-show="loading">Loading photos…</p>

    <div role="alert" class="error-list mt-4" x-cloak x-show="error">
        <span x-text="error"></span>
        <button type="button" class="link" @click="load(page)">Try again</button>
    </div>

    <p
        class="mt-4 text-slate-600"
        x-cloak
        x-show="!loading && !error && photos.length === 0"
    >
        No photos have been published here yet.
    </p>

    <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <template x-for="photo in photos" :key="photo.id">
            <article class="panel">
                <a :href="safeLocalUrl(photo.show_url)">
                    <img
                        :src="safeLocalUrl(photo.image_url)"
                        :alt="photo.title"
                        class="gallery-photo"
                        :class="filterClass(photo.filter)"
                        loading="lazy"
                    >
                </a>

                <h3 class="mt-3 text-lg font-bold">
                    <a
                        :href="safeLocalUrl(photo.show_url)"
                        x-text="photo.title"
                    ></a>
                </h3>

                <p class="mt-2 text-sm">
                    By
                    <a
                        class="link"
                        :href="safeLocalUrl(photo.author_url)"
                        x-text="photo.user.username"
                    ></a>
                </p>

                <p
                    class="mt-3 text-slate-700"
                    x-text="photo.body.length > 150 ? photo.body.slice(0, 150) + '…' : photo.body"
                ></p>

                <a class="link mt-3 inline-block" :href="safeLocalUrl(photo.show_url)">
                    Read more
                </a>
            </article>
        </template>
    </div>

    <div
        class="mt-6 flex flex-wrap items-center gap-4"
        x-cloak
        x-show="!error && lastPage > 1"
    >
        <button
            type="button"
            class="button"
            :disabled="loading || page <= 1"
            @click="load(page - 1)"
        >
            Previous photos
        </button>

        <span x-text="'Page ' + page + ' of ' + lastPage"></span>

        <button
            type="button"
            class="button"
            :disabled="loading || page >= lastPage"
            @click="load(page + 1)"
        >
            Next photos
        </button>
    </div>
</section>