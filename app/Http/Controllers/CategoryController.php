<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('books')->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))->orderBy('name')->paginate(10)->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.form', ['category' => new Category]);
    }

    public function store(Request $request)
    {
        Category::create($this->validatedCategoryData($request));

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validatedCategoryData($request, $category));

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        try {
            DB::transaction(function () use ($category): void {
                $category->books()->update(['category_id' => null]);
                $category->delete();
            });
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('categories.index')->with('error', 'Category could not be deleted. Please try again.');
        }

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

    /**
     * @return array{name: string, description: ?string}
     */
    private function validatedCategoryData(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['name'] = trim($data['name']);
        $data['description'] = isset($data['description']) ? trim($data['description']) : null;

        $duplicate = Category::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
            ->when($category, fn ($query) => $query->where('id', '!=', $category->getKey()))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'name' => 'A category with this name already exists.',
            ]);
        }

        return $data;
    }
}
