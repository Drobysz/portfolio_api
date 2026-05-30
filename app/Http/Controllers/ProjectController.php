<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::query()
            ->with('stacks')
            ->published()
            ->when($request->filled('stack'), function ($query) use ($request): void {
                $stack = $request->string('stack')->toString();

                $query->whereHas('stacks', fn ($stackQuery) => $stackQuery
                    ->where('name', $stack)
                    ->when(ctype_digit($stack), fn ($stackQuery) => $stackQuery->orWhere('id', $stack)));
            })
            ->ordered()
            ->get();

        return ProjectResource::collection($projects);
    }

    public function show(Request $request, string $project)
    {
        $isAdmin = $request->user('sanctum')?->isAdmin() === true;

        $model = Project::query()
            ->with('stacks')
            ->where(fn ($query) => $query
                ->where('slug', $project)
                ->when(ctype_digit($project), fn ($query) => $query->orWhere('id', $project)))
            ->when(! $isAdmin, fn ($query) => $query->published())
            ->first();

        abort_if(! $model, Response::HTTP_NOT_FOUND, 'Project not found.');

        return new ProjectResource($model);
    }
}
