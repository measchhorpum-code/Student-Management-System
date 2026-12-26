<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use Illuminate\Http\Request;

class FeeCategoryController extends Controller
{
    public function index()
    {
        $categories = FeeCategory::latest()->paginate(12);

        return view('finance.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:fee_categories,name',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:one_time,term,monthly,annual',
        ]);
        FeeCategory::create($data);

        return back()->with('success', __('Fee category created successfully.'));
    }

    public function update(Request $request, FeeCategory $feeCategory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:fee_categories,name,'.$feeCategory->id,
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:one_time,term,monthly,annual',
        ]);
        $feeCategory->update($data);

        return back()->with('success', __('Fee category updated successfully.'));
    }

    public function destroy(FeeCategory $feeCategory)
    {
        if ($feeCategory->studentFees()->exists()) {
            return back()->withErrors(__('Delete assigned student fees before removing this category.'));
        }
        $feeCategory->delete();

        return back()->with('success', __('Fee category deleted successfully.'));
    }
}
