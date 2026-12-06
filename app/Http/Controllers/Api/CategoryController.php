<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        return CategoryResource::collection($categories);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $request->user()->categories()->create($request->validated());
        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $id)
    {
        $category = $request->user()->categories()->find($id);

        if (! $category) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }

        return new CategoryResource($category);
    }

    public function update(StoreCategoryRequest $request, string $id)
    {
        $category = $request->user()->categories()->find($id);

        if (! $category) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }

        $category->update($request->validated());
        return new CategoryResource($category);
    }

    public function destroy(Request $request, string $id)
    {
        $category = $request->user()->categories()->find($id);

        if (! $category) {
            return response()->json(['message' => 'Categoría no encontrada'], 404);
        }

        $category->delete();
        return response()->json(null, 204);
    }
}