<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProjectResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'period' => $this->period,
            'tag' => $this->tag,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'cover_image_path' => $this->cover_image_path,
            'cover_image_url' => $this->storageUrl($this->cover_image_path),
            'project_image_path' => $this->project_image_path,
            'project_image_url' => $this->storageUrl($this->project_image_path),
            'project_url' => $this->project_url,
            'repository_url' => $this->repository_url,
            'sort_order' => $this->sort_order,
            'is_published' => $this->is_published,
            'stacks' => StackResource::collection($this->whenLoaded('stacks')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    private function storageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        try {
            $url = Storage::disk(config('filesystems.default'))->url($path);
            $version = $this->updated_at?->getTimestamp();

            if (! $version) {
                return $url;
            }

            $separator = str_contains($url, '?') ? '&' : '?';

            return "{$url}{$separator}v={$version}";
        } catch (Throwable) {
            return null;
        }
    }
}
