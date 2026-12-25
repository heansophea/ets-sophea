<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::forUser(auth()->id())->withCount('transactions');

        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->orderBy('type')->orderBy('name')->paginate(12)->withQueryString();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'ប្រភេទត្រូវបានបង្កើតដោយជោគជ័យ។');
    }

    public function edit(Category $category): View
    {
        $this->authorizeOwner($category);

        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorizeOwner($category);

        $category->update([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'ប្រភេទត្រូវបានកែប្រែដោយជោគជ័យ។');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeOwner($category);

        if ($category->transactions()->exists()) {
            return back()->with('error', 'មិនអាចលុបប្រភេទដែលកំពុងត្រូវបានប្រើប្រាស់ដោយប្រតិបត្តិការបានទេ។');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'ប្រភេទត្រូវបានលុបដោយជោគជ័យ។');
    }

    private function authorizeOwner(Category $category): void
    {
        if ($category->user_id !== auth()->id()) {
            abort(403, 'អ្នកមិនមានសិទ្ធិចូលប្រើទិន្នន័យនេះទេ។');
        }
    }
}
