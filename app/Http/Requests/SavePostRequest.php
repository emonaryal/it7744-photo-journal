<?php

namespace App\Http\Requests;

use App\Models\Post;
use App\Support\InputRules;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $this->user() !== null
            && (! $post || $this->user()->can('update', $post));
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => InputRules::text($this->input('title')),
            'body' => InputRules::text($this->input('body'), true),
        ]);
    }

    public function rules(): array
    {
        $creating = $this->route('post') === null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'image' => InputRules::image($creating),
            'filter' => ['required', Rule::in(Post::FILTERS)],
            'submission_key' => [
                $creating ? 'required' : 'prohibited',
                'uuid',
            ],
            'user_id' => ['prohibited'],
            'is_admin' => ['prohibited'],
        ];
    }
}