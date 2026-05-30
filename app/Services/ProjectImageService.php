<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectImageService
{
    public const COVER_DIRECTORY = 'covers';
    public const PROJECT_DIRECTORY = 'project';

    public function storeCover(Project $project, UploadedFile $image): string
    {
        return $this->store($project, $image, self::COVER_DIRECTORY, 'cover');
    }

    public function storeProject(Project $project, UploadedFile $image): string
    {
        return $this->store($project, $image, self::PROJECT_DIRECTORY, 'project');
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }

    private function store(Project $project, UploadedFile $image, string $directory, string $suffix): string
    {
        $extension = strtolower($image->extension() ?: $image->getClientOriginalExtension() ?: 'bin');
        $filename = sprintf('%s-%s.%s', Str::slug($project->slug ?: $project->title), $suffix, $extension);
        $path = sprintf('%s/%d/%s', $directory, $project->id, $filename);

        Storage::disk(config('filesystems.default'))->putFileAs(
            sprintf('%s/%d', $directory, $project->id),
            $image,
            $filename,
            ['CacheControl' => 'no-cache, max-age=0, must-revalidate']
        );

        return $path;
    }
}
