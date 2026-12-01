<x-layout title="Edit post">
    <section
        class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="edit-post-heading"
    >
        <h1 id="edit-post-heading" class="text-2xl font-bold">
            Edit post
        </h1>

        <form
            method="POST"
            action="{{ route('posts.update', $post) }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-6"
        >
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="block font-medium">
                    Title
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $post->title) }}"
                    maxlength="255"
                    required
                    aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
                    @error('title') aria-describedby="title-error" @enderror
                    class="mt-2 w-full rounded-lg border border-slate-400 px-3 py-2"
                >

                @error('title')
                    <p id="title-error" class="mt-1 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="body" class="block font-medium">
                    Description
                </label>

                <textarea
                    id="body"
                    name="body"
                    rows="8"
                    maxlength="10000"
                    required
                    aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}"
                    @error('body') aria-describedby="body-error" @enderror
                    class="mt-2 w-full rounded-lg border border-slate-400 px-3 py-2"
                >{{ old('body', $post->body) }}</textarea>

                @error('body')
                    <p id="body-error" class="mt-1 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button
                    type="submit"
                    class="rounded-lg bg-teal-700 px-5 py-3 font-medium text-white hover:bg-teal-800"
                >
                    Save changes
                </button>

                <a
                    href="{{ route('posts.show', $post) }}"
                    class="text-teal-700 underline"
                >
                    Cancel
                </a>
            </div>
                        <div>
                <label for="image" class="block font-medium">
                    Replacement photo (optional)
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    aria-describedby="image-help image-error"
                    aria-invalid="{{ $errors->has('image') ? 'true' : 'false' }}"
                    class="mt-2 block w-full rounded-lg border border-slate-400 p-3"
                >

                <p id="image-help" class="mt-2 text-sm text-slate-600">
                    Leave empty to keep the current photo.
                    JPEG, PNG or WebP; up to 2 MB and 6000 × 6000 pixels.
                </p>

                <p id="image-error" class="mt-1 text-sm text-red-700">
                    @error('image')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div>
                <label for="filter" class="block font-medium">
                    Photo filter
                </label>

                <select
                    id="filter"
                    name="filter"
                    required
                    aria-describedby="filter-error"
                    aria-invalid="{{ $errors->has('filter') ? 'true' : 'false' }}"
                    class="mt-2 w-full rounded-lg border border-slate-400 bg-white px-3 py-2"
                >
                    <option
                        value="none"
                        @selected(old('filter', $post->filter) === 'none')
                    >
                        Original
                    </option>

                    <option
                        value="grayscale"
                        @selected(old('filter', $post->filter) === 'grayscale')
                    >
                        Black and white
                    </option>

                    <option
                        value="sepia"
                        @selected(old('filter', $post->filter) === 'sepia')
                    >
                        Sepia
                    </option>
                </select>

                <p id="filter-error" class="mt-1 text-sm text-red-700">
                    @error('filter')
                        {{ $message }}
                    @enderror
                </p>
            </div>
        </form>
    </section>
</x-layout>