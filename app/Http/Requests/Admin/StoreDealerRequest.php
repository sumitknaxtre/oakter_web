<?php

namespace App\Http\Requests\Admin;

use App\Models\Dealer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDealerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:50'],
            'state' => ['required', 'string', Rule::in(Dealer::adminRegionOptions())],
            'district' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'is_prime' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'has_instagram' => ['sometimes', 'boolean'],
            'has_youtube' => ['sometimes', 'boolean'],
            'has_website' => ['sometimes', 'boolean'],
            'has_location' => ['sometimes', 'boolean'],
            'instagram_url' => ['nullable', 'string', 'max:2048'],
            'youtube_url' => ['nullable', 'string', 'max:2048'],
            'website_url' => ['nullable', 'string', 'max:2048'],
            'map_url' => ['nullable', 'string', 'max:2048'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $this->validateEnabledLink(
                $validator,
                enabled: $this->boolean('has_instagram'),
                attribute: 'instagram_url',
                value: $this->input('instagram_url'),
                emptyMessage: 'Paste an Instagram link, or untick Instagram.',
                invalidMessage: 'Paste an Instagram https:// link, or untick Instagram.',
                pattern: '#^https://([a-z0-9-]+\.)*instagram\.com(/|$)#i',
            );

            $this->validateEnabledLink(
                $validator,
                enabled: $this->boolean('has_youtube'),
                attribute: 'youtube_url',
                value: $this->input('youtube_url'),
                emptyMessage: 'Paste a YouTube link, or untick YouTube.',
                invalidMessage: 'Paste a YouTube https:// link (youtube.com or youtu.be), or untick YouTube.',
                pattern: '#^https://(([a-z0-9-]+\.)*youtube\.com|youtu\.be)(/|$)#i',
            );

            $this->validateEnabledLink(
                $validator,
                enabled: $this->boolean('has_website'),
                attribute: 'website_url',
                value: $this->input('website_url'),
                emptyMessage: 'Paste a website link, or untick Website.',
                invalidMessage: 'Paste a valid http:// or https:// website link, or untick Website.',
                pattern: '#^https?://#i',
            );

            $this->validateEnabledLink(
                $validator,
                enabled: $this->boolean('has_location'),
                attribute: 'map_url',
                value: $this->input('map_url'),
                emptyMessage: 'Paste the Google Maps share link, or untick Location.',
                invalidMessage: 'Paste a Google Maps https:// link, or untick Location.',
                pattern: '#^https://((maps\.app\.goo\.gl|goo\.gl/maps)|(([a-z0-9-]+\.)*(google\.com/maps|maps\.google\.com)))#i',
            );
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_prime' => $this->boolean('is_prime'),
            'has_instagram' => $this->boolean('has_instagram'),
            'has_youtube' => $this->boolean('has_youtube'),
            'has_website' => $this->boolean('has_website'),
            'has_location' => $this->boolean('has_location'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'instagram_url' => $this->filled('instagram_url') ? trim((string) $this->input('instagram_url')) : null,
            'youtube_url' => $this->filled('youtube_url') ? trim((string) $this->input('youtube_url')) : null,
            'website_url' => $this->filled('website_url') ? trim((string) $this->input('website_url')) : null,
            'map_url' => $this->filled('map_url') ? trim((string) $this->input('map_url')) : null,
        ]);
    }

    private function validateEnabledLink(
        Validator $validator,
        bool $enabled,
        string $attribute,
        mixed $value,
        string $emptyMessage,
        string $invalidMessage,
        string $pattern,
    ): void {
        if (! $enabled) {
            return;
        }

        $link = is_string($value) ? trim($value) : '';

        if ($link === '') {
            $validator->errors()->add($attribute, $emptyMessage);

            return;
        }

        if (! preg_match($pattern, $link)) {
            $validator->errors()->add($attribute, $invalidMessage);
        }
    }
}
