<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PageService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    protected $pageService;

    public function __construct(PageService $pageService)
    {
        $this->pageService = $pageService;
    }

    public function index()
    {
        return Inertia::render('Admin/Pages/Index', [
            'pages' => $this->pageService->getAllPages()
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Pages/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $this->pageService->storePage($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit($id)
    {
        return Inertia::render('Admin/Pages/Edit', [
            'page' => \App\Models\Page::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'status' => 'boolean',
        ]);

        $this->pageService->updatePage($id, $request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('upload')) {
            $imageUploadService = app(\App\Services\ImageUploadService::class);
            $url = $imageUploadService->uploadToPublicDir($request->file('upload'), 'uploads/pages');
            
            return response()->json([
                'url' => asset($url)
            ]);
        }

        return response()->json(['error' => 'No image uploaded.'], 400);
    }

    public function destroy($id)
    {
        $this->pageService->deletePage($id);

        return back()->with('success', 'Page deleted successfully.');
    }
}
