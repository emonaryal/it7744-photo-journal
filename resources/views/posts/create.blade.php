<x-layout title="Create a post">
    <section
        class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="create-post-heading"
    >
        <h1 id="create-post-heading" class="text-2xl font-bold">
            Create a post
        </h1>

        <p class="mt-2 text-slate-600">
            Give your post a title and describe your moment.
        </p>

        <form
            method="POST"
            action="{{ route('posts.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-6"
        >
            @csrf

            <div>
                <label for="title" class="block font-medium">
                    Title
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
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
                >{{ old('body') }}</textarea>

                @error('body')
                    <p id="body-error" class="mt-1 text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

                        <div>
                <label for="image" class="block font-medium">
                    Photo
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    aria-describedby="image-help image-error"
                    aria-invalid="{{ $errors->has('image') ? 'true' : 'false' }}"
                    class="mt-2 block w-full rounded-lg border border-slate-400 p-3"
                >

                <p id="image-help" class="mt-2 text-sm text-slate-600">
                    Choose a JPEG, PNG or WebP photo up to 2 MB.
                    Maximum dimensions: 6000 × 6000 pixels.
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
                    <option value="none" @selected(old('filter', 'none') === 'none')>
                        Original
                    </option>

                    <option value="grayscale" @selected(old('filter') === 'grayscale')>
                        Black and white
                    </option>

                    <option value="sepia" @selected(old('filter') === 'sepia')>
                        Sepia
                    </option>
                </select>

                <p id="filter-error" class="mt-1 text-sm text-red-700">
                    @error('filter')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button
                    type="submit"
                    class="rounded-lg bg-teal-700 px-5 py-3 font-medium text-white hover:bg-teal-800"
                >
                    Publish post
                </button>

                <a
                    href="{{ route('dashboard') }}"
                    class="text-teal-700 underline"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layout>