<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function index()
    {
        $ads = Advertisement::orderBy('order')->orderBy('id')->get();
        return view('admin.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string|max:2000',
            'store_name' => 'nullable|string|max:255',
            'link' => 'nullable|string|url|max:500',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'store_name' => $request->store_name,
            'link' => $request->link ?: null,
            'order' => (int) $request->input('order', 0),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('advertisements', 'public');
        }

        Advertisement::create($data);

        return redirect()->route('admin.ads.index')->with('success', 'تمت إضافة الإعلان.');
    }

    public function edit(Advertisement $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Advertisement $ad)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string|max:2000',
            'store_name' => 'nullable|string|max:255',
            'link' => 'nullable|string|url|max:500',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'store_name' => $request->store_name,
            'link' => $request->link ?: null,
            'order' => (int) $request->input('order', 0),
        ];

        if ($request->hasFile('image')) {
            if ($ad->image && Storage::disk('public')->exists($ad->image)) {
                Storage::disk('public')->delete($ad->image);
            }
            $data['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $ad->update($data);

        return redirect()->route('admin.ads.index')->with('success', 'تم تحديث الإعلان.');
    }

    public function destroy(Advertisement $ad)
    {
        if ($ad->image && Storage::disk('public')->exists($ad->image)) {
            Storage::disk('public')->delete($ad->image);
        }
        $ad->delete();
        return redirect()->route('admin.ads.index')->with('success', 'تم حذف الإعلان.');
    }
}
