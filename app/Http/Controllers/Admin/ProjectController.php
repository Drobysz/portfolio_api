<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectImageService $images) {}

    public function index()
    {
        Gate::authorize('viewAny', Project::class);

        return ProjectResource::collection(
            Project::query()->with('stacks')->ordered()->paginate(20)
        );
    }

    public function store(StoreProjectRequest $request)
    {
        Gate::authorize('create', Project::class);

        $project = DB::transaction(function () use ($request): Project {
            $data = $request->projectData();
            $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

            $project = Project::query()->create($data);

            if ($request->hasFile('cover')) {
                $project->cover_image_path = $this->images->storeCover($project, $request->file('cover'));
            }

            if ($request->hasFile('project')) {
                $project->project_image_path = $this->images->storeProject($project, $request->file('project'));
            }

            $project->save();
            $project->stacks()->createMany($request->stackData());

            return $project->load('stacks');
        });

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Project $project): ProjectResource
    {
        Gate::authorize('view', $project);

        return new ProjectResource($project->load('stacks'));
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        Gate::authorize('update', $project);

        $oldCover = $project->cover_image_path;
        $oldProject = $project->project_image_path;
        $newCover = null;
        $newProject = null;

        if ($request->hasFile('cover')) {
            $newCover = $this->images->storeCover($project, $request->file('cover'));
        }

        if ($request->hasFile('project')) {
            $newProject = $this->images->storeProject($project, $request->file('project'));
        }

        $project = DB::transaction(function () use ($request, $project, $newCover, $newProject): Project {
            $data = $request->projectData();
            $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

            if ($newCover) {
                $data['cover_image_path'] = $newCover;
            }

            if ($newProject) {
                $data['project_image_path'] = $newProject;
            }

            $project->update($data);

            if ($newCover || $newProject) {
                $project->touch();
            }

            $project->stacks()->delete();
            $project->stacks()->createMany($request->stackData());

            return $project->refresh()->load('stacks');
        });

        if ($newCover && $oldCover !== $newCover) {
            $this->images->delete($oldCover);
        }

        if ($newProject && $oldProject !== $newProject) {
            $this->images->delete($oldProject);
        }

        return new ProjectResource($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        Gate::authorize('delete', $project);

        $cover = $project->cover_image_path;
        $projectImage = $project->project_image_path;

        $project->delete();

        $this->images->delete($cover);
        $this->images->delete($projectImage);

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
