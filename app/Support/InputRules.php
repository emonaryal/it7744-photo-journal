<?php

namespace App\Support;

use App\Models\User;
use Closure;
use Illuminate\Validation\Rule;

final class InputRules
{
    public static function text(mixed $value, bool $multiline = false): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $value = strip_tags($value);

        $value = preg_replace(
            '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',
            '',
            $value
        ) ?? '';

        return trim(
            $multiline
                ? str_replace("\r\n", "\n", $value)
                : (preg_replace('/\s+/u', ' ', $value) ?? '')
        );
    }

    public static function identity(?User $user = null): array
    {
        return [
            'username' => [
                'bail',
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/\A[a-z0-9_]+\z/',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:254',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
        ];
    }

    public static function password(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:8',
            'confirmed',
            function (string $attribute, mixed $value, Closure $fail): void {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('The password must not exceed 72 bytes.');
                }
            },
        ];
    }

    public static function image(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
            'dimensions:max_width=6000,max_height=6000',
        ];
    }
}