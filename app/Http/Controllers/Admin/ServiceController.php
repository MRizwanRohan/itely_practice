<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ImageUploadService;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function __construct(
        protected ServiceService $serviceService,
        protected ImageUploadService $imageUploadService
    ) {
        $this->middleware(['auth', 'verified', 'role:Admin']);
    }

    public function index()
    {
        $services = $this->serviceService->list(request()->only(['search', 'page']), 15);

        return Inertia::render('Admin/Services/Index', [
            'services' => $services,
            'filters' => request()->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Services/Create', [
            'parents' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'parent_id' => 'nullable|exists:services,id',
        ]);

        $payload['slug'] = $this->generateUniqueSlug($payload['name']);

        if ($request->hasFile('image')) {
            $payload['image'] = $this->imageUploadService->uploadToPublicDir($request->file('image'));
        }

        $this->serviceService->create($payload);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return Inertia::render('Admin/Services/Edit', [
            'service' => $service,
            'parents' => Service::where('id', '!=', $service->id)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $payload = $request->validate([
            'name'         => 'required|string|max:255',
            'content'      => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'remove_image' => 'nullable|boolean',
            'parent_id'    => ['nullable', 'exists:services,id', 'not_in:' . $service->id],
        ]);

        if ($payload['name'] !== $service->name) {
            $payload['slug'] = $this->generateUniqueSlug($payload['name'], $service->id);
        }

        if ($request->hasFile('image')) {
            // Upload new image
            $payload['image'] = $this->imageUploadService->uploadToPublicDir($request->file('image'));

            // Delete old image if existed
            if ($service->image) {
                $this->imageUploadService->deleteFromPublicDir($service->image);
            }
        } elseif ($request->boolean('remove_image')) {
            // User explicitly removed the image without a replacement
            if ($service->image) {
                $this->imageUploadService->deleteFromPublicDir($service->image);
            }
            $payload['image'] = null;
        } else {
            // No change — keep existing image path
            unset($payload['image']);
        }

        // Remove helper flag before persisting
        unset($payload['remove_image']);

        $this->serviceService->update($service, $payload);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Service::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            $this->imageUploadService->deleteFromPublicDir($service->image);
        }

        $this->serviceService->delete($service);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'services' => 'required|array',
            'services.*.id' => 'required|exists:services,id',
            'services.*.order' => 'required|integer',
        ]);

        foreach ($request->services as $item) {
            Service::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return back()->with('success', 'Order updated successfully.');
    }
}
