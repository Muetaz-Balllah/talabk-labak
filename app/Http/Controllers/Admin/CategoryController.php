<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|in:general,food',
            'order' => 'nullable|integer|min:0',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:1024',
        ]);

        $slug = Str::slug($request->name);
        $base = $slug;
        $i = 0;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $base . '-' . (++$i);
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'parent_id' => null,
            'section' => $request->section ?: null,
            'order' => (int) $request->input('order', 0),
        ];
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'تمت إضافة الفئة.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|in:general,food',
            'order' => 'nullable|integer|min:0',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:1024',
        ]);

        $slug = Str::slug($request->name);
        if ($slug !== $category->slug) {
            $base = $slug;
            $i = 0;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $base . '-' . (++$i);
            }
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'section' => $request->section ?: null,
            'order' => (int) $request->input('order', 0),
        ];
        if ($request->hasFile('icon')) {
            if ($category->icon && str_starts_with($category->icon, 'categories/')) {
                Storage::disk('public')->delete($category->icon);
            }
            $data['icon'] = $request->file('icon')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'تم تحديث الفئة.');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'لا يمكن حذف الفئة لأنها تحتوي على فئات فرعية. احذف الفئات الفرعية أولاً.');
        }
        if ($category->products()->exists()) {
            return back()->with('error', 'لا يمكن حذف الفئة لأنها مرتبطة بمنتجات. انقل المنتجات أو احذفها أولاً.');
        }
        if ($category->icon && str_starts_with($category->icon, 'categories/')) {
            Storage::disk('public')->delete($category->icon);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'تم حذف الفئة.');
    }

    public function updateIcon(Request $request, Category $category)
    {
        $request->validate([
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:1024',
        ]);
        if ($category->icon && str_starts_with($category->icon, 'categories/')) {
            Storage::disk('public')->delete($category->icon);
        }
        $path = $request->file('icon')->store('categories', 'public');
        $category->update(['icon' => $path]);
        return back()->with('success', 'تم تحديث أيقونة الفئة.');
    }
}
