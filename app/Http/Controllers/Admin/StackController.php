<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStackRequest;
use App\Http\Requests\Admin\UpdateStackRequest;
use App\Http\Resources\StackResource;
use App\Models\Stack;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class StackController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Stack::class);

        return StackResource::collection(
            Stack::query()->orderBy('name')->paginate(50)
        );
    }

    public function store(StoreStackRequest $request)
    {
        Gate::authorize('create', Stack::class);

        $stack = Stack::query()->create($request->validated());

        return (new StackResource($stack))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Stack $stack): StackResource
    {
        Gate::authorize('view', $stack);

        return new StackResource($stack->load('project'));
    }

    public function update(UpdateStackRequest $request, Stack $stack): StackResource
    {
        Gate::authorize('update', $stack);

        $stack->update($request->validated());

        return new StackResource($stack->refresh());
    }

    public function destroy(Stack $stack): JsonResponse
    {
        Gate::authorize('delete', $stack);

        $stack->delete();

        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
