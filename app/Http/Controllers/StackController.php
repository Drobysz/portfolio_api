<?php

namespace App\Http\Controllers;

use App\Http\Resources\StackResource;
use App\Models\Stack;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StackController extends Controller
{
    public function index()
    {
        return StackResource::collection(
            Stack::query()
                ->whereHas('project', fn ($query) => $query->published())
                ->orderBy('name')
                ->get()
        );
    }

    public function show(Request $request, string $stack)
    {
        $model = Stack::query()
            ->where('id', $stack)
            ->whereHas('project', fn ($query) => $query->published())
            ->first();

        abort_if(! $model, Response::HTTP_NOT_FOUND, 'Stack not found.');

        return new StackResource($model);
    }
}
