<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount([
            'posts' => fn ($query) => $query->published()
        ])->orderBy('name')->get();

        return CategoryResource::collection($categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $request->merge([
            'slug' => Str::slug($validated['name']),
        ]);

        $validated += $request->validate([
            'slug' => 'required|string|max:255|unique:categories,slug',
        ]);

        $category = Category::create($validated);

        return (new CategoryResource($category))
            ->additional([
                'message' => 'Category created successfully.',
            ])->response()->setStatusCode(201);
    }

    public function show(Category $category)
    {
        $category->loadCount([
            'posts' => fn ($query) => $query->published()
        ]);

        return new CategoryResource($category);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')
                    ->ignore($category->id),
            ],
        ]);

        $request->merge([
            'slug' => Str::slug($validated['name']),
        ]);

        $validated += $request->validate([
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')
                    ->ignore($category->id),
            ],
        ]);

        $category->update($validated);

        return (new CategoryResource($category))
            ->additional([
                'message' => 'Category updated successfully.',
            ]);
    }

    public function destroy(Category $category)
    {
        if ($category->posts()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a category containing posts.',
            ], 409);
        }

        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully.',
        ], 200);
    }
}