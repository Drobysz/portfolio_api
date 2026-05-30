<?php

namespace App\Http\Requests\Admin;

trait StoresProjectPayload
{
    protected function prepareForValidation(): void
    {
        $stacks = $this->input('stacks', []);

        if (is_string($stacks)) {
            $decoded = json_decode($stacks, true);
            $stacks = is_array($decoded) ? $decoded : [];
        }

        $this->merge([
            'is_published' => filter_var($this->input('is_published', false), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? false,
            'sort_order' => $this->input('sort_order', 0),
            'stacks' => array_values(array_filter((array) $stacks, fn ($value) => is_array($value) && ($value['name'] ?? '') !== '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function projectRules(array $slugRule): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => array_merge(['nullable', 'string', 'max:255'], $slugRule),
            'period' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:64'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'repository_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:-100000', 'max:100000'],
            'is_published' => ['boolean'],
            'stacks' => ['array'],
            'stacks.*.name' => ['required', 'string', 'max:255'],
            'stacks.*.technologies' => ['nullable', 'string', 'max:2000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif,gif', 'max:20480', 'dimensions:min_width=1,min_height=1,max_width=6000,max_height=6000'],
            'project' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif,gif', 'max:20480', 'dimensions:min_width=1,min_height=1,max_width=8000,max_height=8000'],
        ];
    }

    /**
     * @return array<string>
     */
    protected function projectFillable(): array
    {
        return [
            'title',
            'slug',
            'period',
            'tag',
            'short_description',
            'description',
            'project_url',
            'repository_url',
            'sort_order',
            'is_published',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function stackData(): array
    {
        return collect($this->validated('stacks', []))
            ->values()
            ->map(fn (array $stack) => [
                'name' => $stack['name'],
                'technologies' => $stack['technologies'] ?? null,
            ])
            ->all();
    }
}
