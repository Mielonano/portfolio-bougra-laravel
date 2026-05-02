<?php

namespace App\Http\Requests;

use App\Models\Skill;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates skill creation and update.
 *
 * Business rules enforced here:
 * 1. Name is required, 2–100 chars.
 * 2. Skill name must be unique per user (case-insensitive) — handled in app layer.
 * 3. Level must be an integer between 1 and 5.
 */
class StoreSkillRequest extends FormRequest
{
    /** Only authenticated users can manage skills */
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $userId   = auth()->id();
        $skillId  = $this->route('skill'); // null on create, set on update

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                // Unique per user, ignoring current record on update
                // We normalize to lowercase before saving, so compare lowercase
                Rule::unique('skills', 'name')
                    ->where('user_id', $userId)
                    ->ignore($skillId),
            ],
            'level' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Skill name is required.',
            'name.min'       => 'Skill name must be at least 2 characters.',
            'name.max'       => 'Skill name cannot exceed 100 characters.',
            'name.unique'    => 'You already have a skill with this name.',
            'level.required' => 'Proficiency level is required.',
            'level.integer'  => 'Level must be a whole number.',
            'level.min'      => 'Level cannot be less than 1 (Beginner).',
            'level.max'      => 'Level cannot be more than 5 (Expert).',
        ];
    }

    /**
     * Normalize the skill name to lowercase before validation
     * so "WordPress" and "wordpress" are treated as the same.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => strtolower(trim($this->name ?? '')),
        ]);
    }
}
