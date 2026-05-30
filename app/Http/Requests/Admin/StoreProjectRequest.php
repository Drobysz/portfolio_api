<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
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
        return $this->projectRules([Rule::unique('projects', 'slug')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        return $this->safe()->only($this->projectFillable());
    }
}
