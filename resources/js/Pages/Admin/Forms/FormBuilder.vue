<template>
  <AdminLayout>
    <template #breadcrumb>
      <span class="font-semibold text-slate-900">Form Builder</span>
    </template>

    <Head :title="pageTitle" />

    <div class="space-y-6">
      <!-- ── Header ── -->
      <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
          <h1 class="text-2xl font-semibold text-slate-900">{{ pageTitle }}</h1>
          <p class="mt-1 text-sm text-slate-500">Build forms with drag-and-drop field order and live preview.</p>
        </div>
        <div class="flex flex-col items-end gap-2">
          <button
            @click="saveForm"
            :disabled="form.processing || hasDuplicateFieldNames"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 disabled:opacity-50"
          >
            <svg v-if="form.processing" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
            </svg>
            {{ form.processing ? 'Saving…' : 'Save Form' }}
          </button>
          <p v-if="hasDuplicateFieldNames" class="text-xs font-medium text-red-500">
            ⚠ Field keys must be unique within this form.
          </p>
        </div>
      </div>

      <!-- ── Three-column builder ── -->
      <div class="grid gap-6 xl:grid-cols-[260px_minmax(0,1fr)_300px]">

        <!-- ① Field Palette -->
        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Field Palette</p>
          <p class="mt-1 text-xs text-slate-400">Click or drag to add to canvas.</p>

          <draggable
            :list="paletteFields"
            item-key="type"
            :group="{ name: 'fields', pull: 'clone', put: false }"
            :clone="cloneField"
            class="mt-4 grid gap-2"
          >
            <template #item="{ element }">
              <button
                type="button"
                @click="appendField(element.type)"
                class="group flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm transition hover:border-slate-900 hover:bg-slate-900"
              >
                <span class="text-lg leading-none">{{ fieldIcon(element.type) }}</span>
                <span class="font-medium text-slate-700 transition group-hover:text-white">{{ element.label }}</span>
              </button>
            </template>
          </draggable>
        </section>

        <!-- ② Builder Canvas -->
        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
          <!-- Form meta -->
          <div class="grid gap-4 sm:grid-cols-2">
            <label class="block">
              <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Form Name</span>
              <input
                v-model="form.name"
                type="text"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              />
            </label>
            <label class="block">
              <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Service</span>
              <select
                v-model="form.service_id"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              >
                <option value="">Select service</option>
                <option v-for="service in services" :key="service.id" :value="service.id">{{ service.name }}</option>
              </select>
            </label>
            <label class="block">
              <span class="text-xs font-semibold uppercase tracking-widest text-slate-400">Status</span>
              <select
                v-model="form.status"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </label>
          </div>

          <hr class="my-6 border-slate-100" />

          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Canvas</p>
              <p class="mt-0.5 text-xs text-slate-400">Drag to reorder · Click to configure</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
              {{ form.fields.length }} {{ form.fields.length === 1 ? 'field' : 'fields' }}
            </span>
          </div>

          <draggable
            v-model="form.fields"
            item-key="dragId"
            :group="{ name: 'fields', pull: false, put: true }"
            handle=".drag-handle"
            class="mt-4 space-y-2"
          >
            <template #item="{ element }">
              <div
                @click="selectField(element)"
                class="group flex w-full cursor-pointer items-center gap-3 rounded-2xl border px-4 py-3 text-left transition"
                :class="
                  selectedField?.dragId === element.dragId
                    ? 'border-slate-900 bg-slate-900'
                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50'
                "
              >
                <!-- Drag handle -->
                <span
                  class="drag-handle cursor-grab select-none text-lg leading-none opacity-25 transition hover:opacity-60"
                  :class="selectedField?.dragId === element.dragId ? 'text-white' : 'text-slate-400'"
                >⠿</span>

                <!-- Type icon -->
                <span class="shrink-0 text-base leading-none">{{ fieldIcon(element.type) }}</span>

                <!-- Info -->
                <div class="min-w-0 flex-1">
                  <div
                    class="truncate text-sm font-semibold"
                    :class="selectedField?.dragId === element.dragId ? 'text-white' : 'text-slate-900'"
                  >
                    {{ element.label || 'Untitled field' }}
                  </div>
                  <div
                    class="mt-0.5 truncate font-mono text-xs"
                    :class="selectedField?.dragId === element.dragId ? 'text-slate-400' : 'text-slate-400'"
                  >
                    {{ element.name || '—' }}
                  </div>
                </div>

                <!-- Width badge -->
                <span
                  class="shrink-0 rounded-lg px-2 py-1 text-xs font-medium"
                  :class="selectedField?.dragId === element.dragId ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500'"
                >{{ element.column_span }}/12</span>

                <!-- Required dot -->
                <span
                  v-if="element.is_required"
                  class="h-2 w-2 shrink-0 rounded-full"
                  :class="selectedField?.dragId === element.dragId ? 'bg-emerald-400' : 'bg-emerald-500'"
                  title="Required"
                ></span>

                <!-- Duplicate key warning -->
                <span
                  v-if="isDuplicateKey(element)"
                  class="shrink-0 text-sm"
                  title="Duplicate field key"
                >⚠️</span>
              </div>
            </template>
          </draggable>

          <div
            v-if="form.fields.length === 0"
            class="mt-4 flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 py-14 text-center"
          >
            <span class="text-4xl">📋</span>
            <p class="mt-3 text-sm font-medium text-slate-500">No fields yet</p>
            <p class="mt-1 text-xs text-slate-400">Drag from the palette or click a field type to start.</p>
          </div>
        </section>

        <!-- ③ Field Settings -->
        <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Field Settings</p>

          <!-- No selection state -->
          <div
            v-if="!selectedField"
            class="mt-5 flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 py-14 text-center"
          >
            <span class="text-4xl">👆</span>
            <p class="mt-3 text-sm font-medium text-slate-500">No field selected</p>
            <p class="mt-1 text-xs text-slate-400">Click a field in the canvas to configure it.</p>
          </div>

          <div v-else class="mt-5 space-y-5">

            <!-- Label -->
            <div>
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Label</label>
              <input
                v-model="selectedField.label"
                type="text"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              />
            </div>

            <!-- Field key -->
            <div>
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Field Key</label>
              <input
                v-model="selectedField.name"
                type="text"
                class="mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-2.5 font-mono text-sm text-slate-900 transition focus:outline-none"
                :class="isDuplicateKey(selectedField) ? 'border-red-400 focus:border-red-500' : 'border-slate-200 focus:border-slate-900'"
              />
              <p v-if="isDuplicateKey(selectedField)" class="mt-1 text-xs font-medium text-red-500">
                ⚠ This key is already used by another field.
              </p>
            </div>

            <!-- Type -->
            <div>
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Type</label>
              <select
                v-model="selectedField.type"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              >
                <option v-for="opt in fieldTypes" :key="opt.type" :value="opt.type">
                  {{ fieldIcon(opt.type) }} {{ opt.label }}
                </option>
              </select>
            </div>

            <!-- Placeholder -->
            <div>
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Placeholder</label>
              <input
                v-model="selectedField.placeholder"
                type="text"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
              />
            </div>

            <!-- Required + Column Width -->
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Required</label>
                <button
                  type="button"
                  @click="selectedField.is_required = !selectedField.is_required"
                  class="mt-2 flex w-full items-center justify-between rounded-xl border px-4 py-2.5 text-sm font-medium transition"
                  :class="
                    selectedField.is_required
                      ? 'border-emerald-400 bg-emerald-50 text-emerald-700'
                      : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-slate-300'
                  "
                >
                  <span>{{ selectedField.is_required ? 'Yes' : 'No' }}</span>
                  <span>{{ selectedField.is_required ? '✓' : '○' }}</span>
                </button>
              </div>
              <div>
                <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Width</label>
                <select
                  v-model.number="selectedField.column_span"
                  class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
                >
                  <option v-for="width in gridOptions" :key="width" :value="width">{{ width }}/12</option>
                </select>
              </div>
            </div>

            <!-- Options (select / radio / checkbox) -->
            <div v-if="['select', 'radio', 'checkbox'].includes(selectedField.type)">
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Options</label>
              <p class="mt-1 text-xs text-slate-400">One option per line.</p>
              <textarea
                v-model="selectedField.optionsText"
                rows="5"
                class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
                placeholder="Option A&#10;Option B&#10;Option C"
              ></textarea>
              <div v-if="selectedField.options?.length" class="mt-2 flex flex-wrap gap-1.5">
                <span
                  v-for="opt in selectedField.options"
                  :key="opt"
                  class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs text-slate-600"
                >{{ opt }}</span>
              </div>
            </div>

            <!-- ── Validation Rule Builder ── -->
            <div>
              <label class="text-xs font-semibold uppercase tracking-widest text-slate-400">Validation Rules</label>

              <!-- Active rule chips -->
              <div v-if="parsedRules.length" class="mt-2 flex flex-wrap gap-1.5">
                <span
                  v-for="(rule, i) in parsedRules"
                  :key="i"
                  class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-2.5 py-1 text-xs font-medium text-white"
                >
                  {{ rule.display }}
                  <button
                    type="button"
                    @click="removeRule(i)"
                    class="flex h-4 w-4 items-center justify-center rounded-full text-slate-400 transition hover:bg-white/20 hover:text-white"
                  >×</button>
                </span>
              </div>
              <div
                v-else
                class="mt-2 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-400"
              >
                No rules added yet.
              </div>

              <!-- Rule selector -->
              <div class="mt-3 space-y-2">
                <select
                  v-model="newRuleKey"
                  class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
                >
                  <option value="">＋ Add a rule…</option>
                  <optgroup v-for="group in ruleGroups" :key="group.label" :label="group.label">
                    <option
                      v-for="rule in group.rules"
                      :key="rule.key"
                      :value="rule.key"
                      :disabled="!rule.hasParam && activeRuleKeys.includes(rule.key)"
                    >
                      {{ rule.label }}{{ !rule.hasParam && activeRuleKeys.includes(rule.key) ? ' ✓' : '' }}
                    </option>
                  </optgroup>
                </select>

                <!-- Param input for rules that need a value -->
                <div v-if="selectedRuleDef?.hasParam" class="flex gap-2">
                  <div class="flex-1">
                    <input
                      v-model="newRuleParam"
                      :placeholder="selectedRuleDef.paramPlaceholder"
                      @keyup.enter="addRule"
                      class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 transition focus:border-slate-900 focus:outline-none"
                    />
                    <p class="mt-1 text-xs text-slate-400">{{ selectedRuleDef.paramHint }}</p>
                  </div>
                  <button
                    type="button"
                    @click="addRule"
                    :disabled="!newRuleParam.trim()"
                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700 disabled:opacity-40"
                  >Add</button>
                </div>

                <!-- One-click add for rules without params -->
                <button
                  v-else-if="newRuleKey && selectedRuleDef && !activeRuleKeys.includes(newRuleKey)"
                  type="button"
                  @click="addRule"
                  class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700"
                >
                  Add "{{ selectedRuleDef.label }}"
                </button>
              </div>

              <!-- Raw string (read-only reference) -->
              <div v-if="selectedField.validation_rules" class="mt-3 rounded-xl border border-slate-100 bg-slate-50 px-3 py-2">
                <p class="break-all text-xs text-slate-400">
                  <span class="font-medium text-slate-500">Raw:</span>
                  <code class="ml-1 text-slate-600">{{ selectedField.validation_rules }}</code>
                </p>
              </div>
            </div>

            <!-- Delete -->
            <div class="border-t border-slate-100 pt-4">
              <button
                type="button"
                @click="removeSelectedField"
                class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-100"
              >
                🗑 Delete Field
              </button>
            </div>
          </div>
        </section>
      </div>

      <!-- ── Live Preview ── -->
      <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center gap-3">
          <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">Live Preview</p>
            <p class="mt-0.5 text-xs text-slate-400">Reflects current fields, order, and column widths.</p>
          </div>
        </div>

        <div v-if="form.fields.length === 0" class="mt-4 rounded-3xl border border-dashed border-slate-200 bg-slate-50 py-10 text-center text-sm text-slate-400">
          Add fields to see a live preview.
        </div>

        <div v-else class="mt-6 grid grid-cols-12 gap-4">
          <template v-for="field in form.fields" :key="field.dragId">
            <div :class="previewColClass(field.column_span)" class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
              <!-- Field label -->
              <div class="mb-3 flex items-center gap-1.5">
                <span class="text-sm leading-none">{{ fieldIcon(field.type) }}</span>
                <span class="text-sm font-semibold text-slate-900">
                  {{ field.label || 'Untitled' }}<span v-if="field.is_required" class="ml-0.5 text-red-500">*</span>
                </span>
              </div>

              <!-- Rendered field mockup -->
              <template v-if="field.type === 'textarea'">
                <div class="h-16 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-300">
                  {{ field.placeholder || 'Enter text…' }}
                </div>
              </template>
              <template v-else-if="field.type === 'select'">
                <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-300">
                  <span>{{ field.placeholder || 'Select option…' }}</span>
                  <span>▾</span>
                </div>
              </template>
              <template v-else-if="field.type === 'radio'">
                <div class="space-y-1.5">
                  <div v-for="(opt, i) in (field.options?.slice(0, 3) || ['Option A', 'Option B'])" :key="i" class="flex items-center gap-2">
                    <div class="h-3.5 w-3.5 shrink-0 rounded-full border border-slate-300 bg-white"></div>
                    <span class="text-xs text-slate-500">{{ opt }}</span>
                  </div>
                  <p v-if="field.options?.length > 3" class="text-xs text-slate-400">+{{ field.options.length - 3 }} more…</p>
                </div>
              </template>
              <template v-else-if="field.type === 'checkbox'">
                <div class="space-y-1.5">
                  <div v-for="(opt, i) in (field.options?.slice(0, 3) || ['Option A', 'Option B'])" :key="i" class="flex items-center gap-2">
                    <div class="h-3.5 w-3.5 shrink-0 rounded border border-slate-300 bg-white"></div>
                    <span class="text-xs text-slate-500">{{ opt }}</span>
                  </div>
                  <p v-if="field.options?.length > 3" class="text-xs text-slate-400">+{{ field.options.length - 3 }} more…</p>
                </div>
              </template>
              <template v-else-if="field.type === 'file'">
                <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white py-4 text-center">
                  <span class="text-xl">📎</span>
                  <p class="mt-1 text-xs text-slate-300">Choose file</p>
                </div>
              </template>
              <template v-else>
                <div class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-300">
                  {{ field.placeholder || `${field.label || field.type}…` }}
                </div>
              </template>

              <!-- Validation rule badges -->
              <div v-if="field.validation_rules" class="mt-2 flex flex-wrap gap-1">
                <span
                  v-for="(r, i) in field.validation_rules.split('|').filter(Boolean)"
                  :key="i"
                  class="rounded-md bg-slate-200 px-1.5 py-0.5 text-xs text-slate-500"
                >{{ r }}</span>
              </div>
            </div>
          </template>
        </div>
      </section>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import draggable from 'vuedraggable';

// ── Props ──────────────────────────────────────────────────────────────────
const props = defineProps({
  form: Object,
  services: Array,
  fieldTypes: Array,
  gridOptions: Array,
});

// ── Palette ────────────────────────────────────────────────────────────────
const paletteFields = ref(props.fieldTypes || []);

// ── Inertia form ───────────────────────────────────────────────────────────
const form = useForm({
  name: props.form?.name || '',
  service_id: props.form?.service_id || '',
  status: props.form?.status || 'active',
  fields:
    props.form?.fields?.map((field) => ({
      ...field,
      dragId: `db-${field.id}`,
      optionsText: Array.isArray(field.options)
        ? field.options.join('\n')
        : (field.options ?? []).join('\n'),
    })) || [],
});

// ── Selected field ─────────────────────────────────────────────────────────
const selectedField = ref(form.fields[0] || null);

// ── Helpers ────────────────────────────────────────────────────────────────
const pageTitle = computed(() => (props.form ? 'Edit Form' : 'Create Form'));

const hasDuplicateFieldNames = computed(() => {
  const names = form.fields.map((f) => f.name).filter(Boolean);
  return names.length !== new Set(names).size;
});

function isDuplicateKey(field) {
  if (!field?.name) return false;
  return form.fields.filter((f) => f.name === field.name).length > 1;
}

function fieldIcon(type) {
  const icons = {
    text: '✏️',
    email: '📧',
    number: '🔢',
    textarea: '📝',
    select: '📋',
    radio: '🔘',
    checkbox: '☑️',
    file: '📎',
  };
  return icons[type] || '📄';
}

function generateDragId() {
  return `new-${Date.now()}-${Math.random().toString(36).substring(2, 8)}`;
}

function generateUniqueName(type) {
  const existing = new Set(form.fields.map((f) => f.name));
  let i = 1;
  while (existing.has(`${type}_${i}`)) i++;
  return `${type}_${i}`;
}

function createField(type) {
  return {
    dragId: generateDragId(),
    id: null,
    label: `${type.charAt(0).toUpperCase() + type.slice(1)} field`,
    name: generateUniqueName(type),
    type,
    placeholder: '',
    column_span: 12,
    is_required: false,
    order_index: form.fields.length + 1,
    options: [],
    optionsText: '',
    validation_rules: '',
  };
}

function cloneField(field) {
  return createField(field.type);
}

function appendField(type) {
  const f = createField(type);
  form.fields.push(f);
  selectedField.value = f;
}

function selectField(field) {
  selectedField.value = field;
}

function removeSelectedField() {
  if (!selectedField.value) return;
  const idx = form.fields.findIndex((f) => f.dragId === selectedField.value.dragId);
  if (idx !== -1) form.fields.splice(idx, 1);
  selectedField.value = form.fields[idx] || form.fields[idx - 1] || null;
}

// ── Watchers ───────────────────────────────────────────────────────────────
watch(
  () => form.fields,
  (val) => {
    if (!selectedField.value && val.length) selectedField.value = val[0];
  },
  { deep: true },
);

watch(
  selectedField,
  (field) => {
    if (field && !('optionsText' in field)) {
      field.optionsText = Array.isArray(field.options) ? field.options.join('\n') : '';
    }
  },
  { deep: true },
);

watch(
  () => selectedField.value?.optionsText,
  (val) => {
    if (!selectedField.value) return;
    selectedField.value.options = val
      ? val.split('\n').map((s) => s.trim()).filter(Boolean)
      : [];
  },
);

// ── Validation Rule Builder ────────────────────────────────────────────────
const ruleGroups = [
  {
    label: 'Common',
    rules: [
      { key: 'required', label: 'Required', hasParam: false },
      { key: 'nullable', label: 'Nullable', hasParam: false },
      { key: 'confirmed', label: 'Confirmed (match field)', hasParam: false },
    ],
  },
  {
    label: 'Format',
    rules: [
      { key: 'email', label: 'Email address', hasParam: false },
      { key: 'url', label: 'URL', hasParam: false },
      { key: 'alpha', label: 'Letters only', hasParam: false },
      { key: 'alpha_num', label: 'Alphanumeric', hasParam: false },
      { key: 'alpha_dash', label: 'Letters, numbers, dashes & underscores', hasParam: false },
      { key: 'regex', label: 'Regex pattern', hasParam: true, paramPlaceholder: '/^[A-Z]+$/i', paramHint: 'Laravel regex pattern' },
    ],
  },
  {
    label: 'String / Length',
    rules: [
      { key: 'min', label: 'Min length', hasParam: true, paramPlaceholder: '2', paramHint: 'Minimum number of characters' },
      { key: 'max', label: 'Max length', hasParam: true, paramPlaceholder: '255', paramHint: 'Maximum number of characters' },
      { key: 'size', label: 'Exact length', hasParam: true, paramPlaceholder: '10', paramHint: 'Exact character count' },
      { key: 'between', label: 'Between (length)', hasParam: true, paramPlaceholder: '5,100', paramHint: 'min,max characters' },
    ],
  },
  {
    label: 'Number',
    rules: [
      { key: 'numeric', label: 'Numeric', hasParam: false },
      { key: 'integer', label: 'Integer', hasParam: false },
      { key: 'digits', label: 'Digits (exact)', hasParam: true, paramPlaceholder: '10', paramHint: 'Exact number of digits' },
      { key: 'digits_between', label: 'Digits between', hasParam: true, paramPlaceholder: '5,10', paramHint: 'min,max digit count' },
      { key: 'gt', label: 'Greater than', hasParam: true, paramPlaceholder: '0', paramHint: 'Value must be greater than' },
      { key: 'gte', label: 'Greater than or equal', hasParam: true, paramPlaceholder: '0', paramHint: 'Value must be ≥' },
      { key: 'lt', label: 'Less than', hasParam: true, paramPlaceholder: '100', paramHint: 'Value must be less than' },
      { key: 'lte', label: 'Less than or equal', hasParam: true, paramPlaceholder: '100', paramHint: 'Value must be ≤' },
    ],
  },
  {
    label: 'Date',
    rules: [
      { key: 'date', label: 'Valid date', hasParam: false },
      { key: 'date_format', label: 'Date format', hasParam: true, paramPlaceholder: 'Y-m-d', paramHint: 'PHP date format string' },
      { key: 'after', label: 'After date', hasParam: true, paramPlaceholder: 'today', paramHint: 'Date or field name to compare' },
      { key: 'before', label: 'Before date', hasParam: true, paramPlaceholder: 'today', paramHint: 'Date or field name to compare' },
    ],
  },
  {
    label: 'File',
    rules: [
      { key: 'file', label: 'Must be a file', hasParam: false },
      { key: 'image', label: 'Must be an image', hasParam: false },
      { key: 'mimes', label: 'Allowed MIME types', hasParam: true, paramPlaceholder: 'jpg,png,pdf', paramHint: 'Comma-separated extensions' },
      { key: 'max', label: 'Max file size (KB)', hasParam: true, paramPlaceholder: '2048', paramHint: 'Size in kilobytes' },
    ],
  },
  {
    label: 'Choice',
    rules: [
      { key: 'in', label: 'Value in list', hasParam: true, paramPlaceholder: 'foo,bar,baz', paramHint: 'Comma-separated allowed values' },
      { key: 'not_in', label: 'Value NOT in list', hasParam: true, paramPlaceholder: 'foo,bar', paramHint: 'Comma-separated disallowed values' },
    ],
  },
];

const allRuleDefs = computed(() => ruleGroups.flatMap((g) => g.rules));

const newRuleKey = ref('');
const newRuleParam = ref('');

const selectedRuleDef = computed(() =>
  allRuleDefs.value.find((r) => r.key === newRuleKey.value) || null,
);

// Reset param when rule changes
watch(newRuleKey, () => { newRuleParam.value = ''; });

const parsedRules = computed(() => {
  if (!selectedField.value?.validation_rules) return [];
  return selectedField.value.validation_rules
    .split('|')
    .filter(Boolean)
    .map((r) => {
      const colonIdx = r.indexOf(':');
      const key = colonIdx === -1 ? r : r.slice(0, colonIdx);
      const param = colonIdx === -1 ? null : r.slice(colonIdx + 1);
      const def = allRuleDefs.value.find((d) => d.key === key);
      const label = def?.label || key;
      return {
        key,
        param,
        display: param ? `${label}: ${param}` : label,
        raw: r,
      };
    });
});

const activeRuleKeys = computed(() => parsedRules.value.map((r) => r.key));

function addRule() {
  if (!newRuleKey.value || !selectedField.value) return;
  const def = selectedRuleDef.value;
  if (def?.hasParam && !newRuleParam.value.trim()) return;

  const ruleStr = def?.hasParam
    ? `${newRuleKey.value}:${newRuleParam.value.trim()}`
    : newRuleKey.value;

  const existing = selectedField.value.validation_rules
    ? selectedField.value.validation_rules.split('|').filter(Boolean)
    : [];

  // Avoid duplicate no-param rules
  if (!def?.hasParam && existing.includes(ruleStr)) return;

  existing.push(ruleStr);
  selectedField.value.validation_rules = existing.join('|');
  newRuleKey.value = '';
  newRuleParam.value = '';
}

function removeRule(index) {
  if (!selectedField.value) return;
  const rules = selectedField.value.validation_rules.split('|').filter(Boolean);
  rules.splice(index, 1);
  selectedField.value.validation_rules = rules.join('|');
}

// ── Preview helpers ────────────────────────────────────────────────────────
function previewColClass(span) {
  return (
    {
      12: 'col-span-12',
      6: 'col-span-6',
      4: 'col-span-4',
      3: 'col-span-3',
    }[span] || 'col-span-12'
  );
}

// ── Save ───────────────────────────────────────────────────────────────────
function saveForm() {
  const payload = {
    name: form.name,
    service_id: form.service_id,
    status: form.status,
    fields: form.fields.map((field, index) => {
      const normalized = {
        label: field.label,
        name: field.name,
        type: field.type,
        placeholder: field.placeholder || null,
        column_span: field.column_span,
        is_required: !!field.is_required,
        order_index: index + 1,
        options: field.options || [],
        validation_rules: field.validation_rules || null,
      };
      if (field.id) normalized.id = field.id;
      return normalized;
    }),
  };

  if (props.form) {
    form.put(route('admin.forms.update', props.form.id), { data: payload });
  } else {
    form.post(route('admin.forms.store'), { data: payload });
  }
}
</script>