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