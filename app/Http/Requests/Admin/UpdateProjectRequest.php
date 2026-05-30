<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    use StoresProjectPayload;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $project = $this->route('project');

        return $this->projectRules([
            Rule::unique('projects', 'slug')->ignore($project?->id),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        return $this->safe()->only($this->projectFillable());
    }
}
