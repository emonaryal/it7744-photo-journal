@props([
    'post' => null,
    'action',
    'async' => false,
    'cancel' => null
])

<form
    method="POST"
    action="{{ $action }}"
    enctype="multipart/form-data"
    class="journal-form"
    data-kind="post"
    novalidate
    x-data="{{ $async ? 'publisher' : 'clientForm' }}"
    @if($async)
        @submit.prevent="publish($event.target)"
    @else
        @submit="submit($event)"
    @endif
>
    @csrf

    @if($post)
        @method('PATCH')
    @else
        <input
            type="hidden"
            name="submission_key"
            value="{{ old('submission_key', (string) \Illuminate\Support\Str::uuid()) }}"
        >
    @endif

    <x-form-errors />

    @if($async)
        <p role="status" x-text="message" class="text-teal-800"></p>
    @endif

    <div>
        <label for="title">Title</label>
        <input
            id="title"
            name="title"
            value="{{ old('title', $post?->title) }}"
            maxlength="255"
            required
        >
    </div>

    <div>
        <label for="body">Description</label>
        <textarea
            id="body"
            name="body"
            rows="5"
            maxlength="10000"
            required
        >{{ old('body', $post?->body) }}</textarea>
    </div>

    @if($post?->image)
        <figure>
            <img
                src="{{ Storage::disk('public')->url($post->image) }}"
                alt="{{ $post->title }}"
                class="full-photo {{ ['none' => 'photo-original', 'grayscale' => 'photo-grayscale', 'sepia' => 'photo-sepia'][$post->filter] ?? 'photo-original' }}"
            >
            <figcaption class="help">Current photo</figcaption>
        </figure>
    @endif

    <div>
        <label for="image">
            {{ $post ? 'Replacement photo (optional)' : 'Photo' }}
        </label>

        <input
            id="image"
            name="image"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            @required(!$post)
            aria-describedby="image-help"
            @if($async)
                @change="choose($event.target.files[0])"
            @endif
        >

        <p id="image-help" class="help">
            JPEG, PNG or WebP; up to 2 MB and 6000 × 6000 pixels.
            {{ $post ? 'Leave empty to keep the current photo.' : '' }}
        </p>
    </div>

    @if($async)
        <img
            x-cloak
            x-show="preview"
            :src="preview"
            alt="Selected photo preview"
            class="full-photo"
        >
    @endif

    <div>
        <label for="filter">Photo filter</label>
        <select id="filter" name="filter" required>
            @foreach([
                'none' => 'Original',
                'grayscale' => 'Black and white',
                'sepia' => 'Sepia'
            ] as $value => $label)
                <option
                    value="{{ $value }}"
                    @selected(old('filter', $post?->filter ?? 'none') === $value)
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button
            type="submit"
            class="button"
            :disabled="busy"
            x-text="busy ? 'Please wait…' : '{{ $post ? 'Save changes' : 'Publish photo' }}'"
        >
            {{ $post ? 'Save changes' : 'Publish photo' }}
        </button>

        @if($cancel)
            <a href="{{ $cancel }}" class="link">Cancel</a>
        @endif
    </div>
</form>