<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'kind' => ['required', Rule::in(array_keys(Project::KINDS))],
            'role' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:600'],
            'inside' => ['required', 'string', 'max:400'],
            'stack' => ['required', 'string', 'max:200'],
            'url' => ['nullable', 'url:https,http', 'max:200'],
            'building' => ['required', Rule::in(array_keys(config('portfolio.buildings')))],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort' => ['required', 'integer', 'between:0,999'],
            'is_published' => ['boolean'],
        ];
    }
}
