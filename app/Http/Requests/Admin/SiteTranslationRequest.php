<?php

namespace App\Http\Requests\Admin;

use App\Services\SiteTranslations;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SiteTranslationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(SiteTranslations $translations): array
    {
        return [
            'key' => ['required', 'string', Rule::in(array_keys($translations->defaults()))],
            'values' => ['required', 'array:en,bn'],
            'values.en' => ['present', 'nullable', 'string', 'max:10000'],
            'values.bn' => ['present', 'nullable', 'string', 'max:10000'],
        ];
    }

    /** @return array<int, callable> */
    public function after(SiteTranslations $translations): array
    {
        return [function (Validator $validator) use ($translations): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $defaults = $translations->defaults()[$this->input('key')];
            foreach (['en', 'bn'] as $locale) {
                $value = $this->input('values.'.$locale);
                if ($value === null) {
                    continue;
                }
                preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*/', $defaults[$locale], $placeholders);
                foreach (array_unique($placeholders[0]) as $placeholder) {
                    if (! str_contains($value, $placeholder)) {
                        $validator->errors()->add('values.'.$locale, 'Keep the '.$placeholder.' placeholder in the text.');
                    }
                }
            }
        }];
    }
}
