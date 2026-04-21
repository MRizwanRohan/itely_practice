<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use App\Services\FormBuilderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Inertia\Inertia;

class FormController extends Controller
{
    public function __construct(
        protected FormBuilderService $builderService,
        protected ServiceRepositoryInterface $serviceRepository,
    ) {}

    public function index(Request $request)
    {
        $forms = $this->builderService->list($request->only(['search', 'service_id']), 20);

        return Inertia::render('Admin/Forms/Index', [
            'forms' => $forms,
            'services' => $this->serviceRepository->all(),
            'filters' => $request->only(['search', 'service_id']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Forms/FormBuilder', [
            'form' => null,
            'services' => $this->serviceRepository->all(),
            'fieldTypes' => $this->fieldTypes(),
            'gridOptions' => [12, 6, 4, 3],
        ]);
    }

    public function store(Request $request)
    {
        $payload = $this->validateForm($request);
        $payload['slug'] = $this->generateUniqueSlug($payload['name']);
        $this->builderService->create($payload);

        return redirect()->route('admin.forms.index')
            ->with('success', 'Form created successfully.');
    }

    public function edit(Form $form)
    {
        return Inertia::render('Admin/Forms/FormBuilder', [
            'form' => $form->load('fields'),
            'services' => $this->serviceRepository->all(),
            'fieldTypes' => $this->fieldTypes(),
            'gridOptions' => [12, 6, 4, 3],
        ]);
    }

    public function update(Request $request, Form $form)
    {
        $payload = $this->validateForm($request, $form->id);
        $payload['slug'] = $this->generateUniqueSlug($payload['name'], $form->id);
        $this->builderService->update($form, $payload);

        return redirect()->route('admin.forms.index')->with('success', 'Form updated successfully.');
    }

    public function destroy(Form $form)
    {
        $this->builderService->delete($form);

        return redirect()->route('admin.forms.index')
            ->with('success', 'Form deleted successfully.');
    }

    protected function validateForm(Request $request, int $formId = null): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'status' => 'required|in:active,inactive',
            'fields' => 'required|array|min:1',
            'fields.*.label' => 'required|string|max:255',
            'fields.*.name' => ['required', 'string', 'max:255', 'distinct'],
            'fields.*.type' => 'required|in:text,email,number,select,radio,checkbox,file,textarea',
            'fields.*.placeholder' => 'nullable|string|max:255',
            'fields.*.column_span' => 'required|in:12,6,4,3',
            'fields.*.is_required' => 'boolean',
            'fields.*.order_index' => 'nullable|integer|min:0',
            'fields.*.options' => 'nullable',
            'fields.*.validation_rules' => 'nullable|string|max:1024',
            'fields.*.id' => 'nullable|integer|min:1',
        ];

        $fields = $request->input('fields', []);

        foreach ($fields as $index => $field) {
            if ($formId) {
                $fieldId = $field['id'] ?? null;

                $rules["fields.{$index}.name"] = array_merge(
                    $rules['fields.*.name'],
                    [Rule::unique('form_fields', 'name')
                        ->where(fn ($query) => $query->where('form_id', $formId))
                        ->ignore($fieldId),]
                );
            }
        }

        return $request->validate($rules);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Form::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    protected function fieldTypes(): array
    {
        return [
            ['type' => 'text', 'label' => 'Text'],
            ['type' => 'email', 'label' => 'Email'],
            ['type' => 'number', 'label' => 'Number'],
            ['type' => 'textarea', 'label' => 'Textarea'],
            ['type' => 'select', 'label' => 'Select'],
            ['type' => 'radio', 'label' => 'Radio'],
            ['type' => 'checkbox', 'label' => 'Checkbox'],
            ['type' => 'file', 'label' => 'File'],
        ];
    }
}
