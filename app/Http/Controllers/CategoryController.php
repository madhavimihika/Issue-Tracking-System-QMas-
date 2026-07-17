<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index()
    {
        $categories = Category::with('service')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
  public function create()
{
    $services = Service::all();
    return view('admin.addCategory', compact('services'));
}
    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'category_name' => 'required|string|max:255',
            'sla_hours' => 'required|integer|min:1|max:168',
            'require_refund' => 'nullable|boolean',
        ]);

        // Generate slug from category name
        $slug = Str::slug($request->category_name);

        // Check if slug already exists
        $existingSlug = Category::where('slug', $slug)->first();
        if ($existingSlug) {
            $slug = $slug . '-' . time();
        }

        $category = Category::create([
            'service_id' => $request->service_id,
            'category_name' => $request->category_name,
            'slug' => $slug,
            'sla_hours' => $request->sla_hours,
            'require_refund' => $request->has('require_refund'),
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Category "' . $category->category_name . '" created successfully!');
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $services = Service::all();
        return view('admin.categories.edit', compact('category', 'services'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'category_name' => 'required|string|max:255',
            'sla_hours' => 'required|integer|min:1|max:168',
            'require_refund' => 'nullable|boolean',
        ]);

        // Update slug if category name changed
        if ($category->category_name !== $request->category_name) {
            $slug = Str::slug($request->category_name);
            // Check if new slug already exists
            $existingSlug = Category::where('slug', $slug)->where('id', '!=', $id)->first();
            if ($existingSlug) {
                $slug = $slug . '-' . time();
            }
            $category->slug = $slug;
        }

        $category->service_id = $request->service_id;
        $category->category_name = $request->category_name;
        $category->sla_hours = $request->sla_hours;
        $category->require_refund = $request->has('require_refund');
        $category->save();

        return redirect()->route('admin.categories')
            ->with('success', 'Category "' . $category->category_name . '" updated successfully!');
    }

    /**
     * Remove the specified category
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $categoryName = $category->category_name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category "' . $categoryName . '" deleted successfully!'
        ]);
    }

    /**
     * Get categories by service (for AJAX)
     */
    public function getByService($serviceId)
    {
        $categories = Category::where('service_id', $serviceId)
            ->select('id', 'category_name', 'sla_hours', 'require_refund', 'slug')
            ->get();

        return response()->json($categories);
    }

    /**
     * Get all categories (for AJAX)
     */
    public function getAll()
    {
        $categories = Category::with('service')->get();
        return response()->json($categories);
    }
}