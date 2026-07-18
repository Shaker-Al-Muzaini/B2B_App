<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{

    public function index(Request $request): Response
    {
        $categories = Category::with('parent')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->when($request->parent_id, function ($query, $parentId) {
                if ($parentId === 'root') {
                    $query->roots();
                } else {
                    $query->where('parent_id', $parentId);
                }
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $parentCategories = Category::roots()->orderBy('name')->get(['id', 'name']);

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'parentCategories' => $parentCategories,
            'filters' => $request->only(['search', 'parent_id']),
        ]);
    }

    /**
     * حفظ فئة جديدة في قاعدة البيانات.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'تم إنشاء الفئة بنجاح.');
    }

    /**
     * تحديث فئة معينة.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'لا يمكن حذف هذه الفئة لأنها تحتوي على فئات فرعية مرتبطة بها.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'تم نقل الفئة إلى المهملات بنجاح.');
    }
}
