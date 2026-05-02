<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates certification creation and update.
 *
 * Business rules enforced here:
 * 1. Title is required, 3–200 chars.
 * 2. Organization is required, 2–150 chars.
 * 3. Year must be a realistic integer (1990 to current year).
 * 4. credential_url is optional — but if provided, must be a valid URL.
 */
class StoreCertificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $currentYear = (int) date('Y');

        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:200',
            ],
            'organization' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],
            'year' => [
                'required',
                'integer',
                'min:1990',             // Realistic lower bound
                'max:' . $currentYear,  // Cannot be in the future
            ],
            'credential_url' => [
                'nullable',             // URL is optional
                'url',                  // But must be a valid URL if provided
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'          => 'Certification title is required.',
            'title.min'               => 'Title must be at least 3 characters.',
            'organization.required'   => 'Issuing organization is required.',
            'year.required'           => 'Year obtained is required.',
            'year.integer'            => 'Year must be a valid number.',
            'year.min'                => 'Year cannot be before 1990.',
            'year.max'                => 'Year cannot be in the future.',
            'credential_url.url'      => 'Please enter a valid URL (e.g. https://example.com/cert).',
        ];
    }
}
