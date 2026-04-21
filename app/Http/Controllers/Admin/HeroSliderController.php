<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\HeroSliderService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HeroSliderController extends Controller
{
    protected $heroSliderService;

    public function __construct(HeroSliderService $heroSliderService)
    {
        $this->heroSliderService = $heroSliderService;
    }

    public function index()
    {
        return Inertia::render('Admin/HeroSliders/Index', [
            'sliders' => $this->heroSliderService->getAllSliders()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $this->heroSliderService->storeSlider($request->all());

        return back()->with('success', 'Slider created successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'status' => 'boolean',
        ]);

        $this->heroSliderService->updateSlider($id, $request->all());

        return back()->with('success', 'Slider updated successfully.');
    }

    public function destroy($id)
    {
        $this->heroSliderService->deleteSlider($id);

        return back()->with('success', 'Slider deleted successfully.');
    }
}
