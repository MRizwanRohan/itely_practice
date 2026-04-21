<template>
  <div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-4xl space-y-6">

      <!-- Form header card -->
      <div class="rounded-3xl bg-white p-8 shadow-sm">
        <Head :title="form.name" />
        <div class="space-y-2">
          <h1 class="text-3xl font-semibold text-slate-900">{{ form.name }}</h1>
          <p class="text-sm text-slate-500">{{ form.service?.content }}</p>
        </div>
      </div>

      <!-- ── Success banner ── -->
      <div
        v-if="flash.success"
        class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4"
      >
        <span class="mt-0.5 text-emerald-500">
          <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
        </span>
        <div>
          <p class="text-sm font-semibold text-emerald-800">Submission received</p>
          <p class="mt-0.5 text-sm text-emerald-700">{{ flash.success }}</p>
        </div>
      </div>

      <!-- ── Global validation error banner ── -->
      <div
        v-if="hasErrors && !flash.success"
        class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4"
      >
        <span class="mt-0.5 text-rose-500">
          <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
          </svg>
        </span>
        <div>
          <p class="text-sm font-semibold text-rose-800">Please fix the errors below</p>
          <p class="mt-0.5 text-sm text-rose-700">
            {{ errorCount }} field{{ errorCount !== 1 ? 's' : '' }} need attention.
          </p>
        </div>
      </div>

      <!-- Form card -->
      <div class="rounded-3xl bg-white p-8 shadow-sm">
        <form @submit.prevent="submitForm" class="space-y-6">
          <div class="grid gap-4 md:grid-cols-12">
            <template v-for="field in form.fields" :key="field.id">
              <div :class="fieldClass(field.column_span)">

                <label class="block text-sm font-medium text-slate-700">
                  {{ field.label }}
                  <span v-if="field.is_required" class="ml-1 text-rose-500">*</span>
                </label>

                <!-- text / email / number -->
                <template v-if="['text', 'email', 'number'].includes(field.type)">
                  <input
                    :type="field.type"
                    v-model="formData[field.name]"
                    :placeholder="field.placeholder"
                    class="mt-2 block w-full rounded-2xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:outline-none"
                    :class="errors[field.name] ? 'border-rose-400 focus:border-rose-500' : 'border-slate-200 focus:border-slate-900'"
                  />
                </template>

                <!-- textarea -->
                <template v-else-if="field.type === 'textarea'">
                  <textarea
                    v-model="formData[field.name]"
                    :placeholder="field.placeholder"
                    rows="4"
                    class="mt-2 block w-full rounded-2xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:outline-none"
                    :class="errors[field.name] ? 'border-rose-400 focus:border-rose-500' : 'border-slate-200 focus:border-slate-900'"
                  />
                </template>

                <!-- select -->
                <template v-else-if="field.type === 'select'">
                  <select
                    v-model="formData[field.name]"
                    class="mt-2 block w-full rounded-2xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:outline-none"
                    :class="errors[field.name] ? 'border-rose-400 focus:border-rose-500' : 'border-slate-200 focus:border-slate-900'"
                  >
                    <option value="">Choose…</option>
                    <option v-for="option in field.options" :key="option" :value="option">{{ option }}</option>
                  </select>
                </template>

                <!-- radio -->
                <template v-else-if="field.type === 'radio'">
                  <div class="mt-2 space-y-2">
                    <label
                      v-for="option in field.options"
                      :key="option"
                      class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 transition hover:border-slate-300"
                    >
                      <input
                        type="radio"
                        :name="field.name"
                        :value="option"
                        v-model="formData[field.name]"
                        class="h-4 w-4 border-slate-300 text-slate-900"
                      />
                      <span>{{ option }}</span>
                    </label>
                  </div>
                </template>

                <!-- checkbox -->
                <template v-else-if="field.type === 'checkbox'">
                  <div class="mt-2 space-y-2">
                    <label
                      v-for="option in field.options"
                      :key="option"
                      class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 transition hover:border-slate-300"
                    >
                      <input
                        type="checkbox"
                        :value="option"
                        :name="field.name + '[]'"
                        @change="toggleCheckbox(field.name, option, $event)"
                        :checked="Array.isArray(formData[field.name]) && formData[field.name].includes(option)"
                        class="h-4 w-4 rounded border-slate-300 text-slate-900"
                      />
                      <span>{{ option }}</span>
                    </label>
                  </div>
                </template>

                <!-- file -->
                <template v-else-if="field.type === 'file'">
                  <div
                    class="relative mt-2 flex flex-col items-center justify-center rounded-2xl border-2 border-dashed bg-slate-50 px-4 py-6 text-center transition"
                    :class="errors[field.name] ? 'border-rose-400' : 'border-slate-200 hover:border-slate-400'"
                  >
                    <p class="text-sm text-slate-500">
                      {{ formData[field.name]?.name ?? 'Click to choose a file' }}
                    </p>
                    <input
                      type="file"
                      @change="onFileChange(field.name, $event)"
                      class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                    />
                  </div>
                </template>

                <!-- Field-level error -->
                <p v-if="errors[field.name]" class="mt-1.5 flex items-center gap-1.5 text-sm text-rose-600">
                  <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors[field.name] }}
                </p>

              </div>
            </template>
          </div>

          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-400">
              Fields marked <span class="text-rose-500">*</span> are required.
            </p>
            <button
              type="submit"
              :disabled="submitting"
              class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 disabled:opacity-60"
            >
              <svg v-if="submitting" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
              </svg>
              {{ submitting ? 'Submitting…' : 'Submit' }}
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
  form: Object,
});

// ── Page (for flash messages) ──────────────────────────────────────────────
const page = usePage();

// Safe fallback so template never sees undefined
const flash = computed(() => page.props?.flash ?? {});

// ── Build initial values for the form ──────────────────────────────────────
const initial = {};
props.form.fields.forEach((f) => {
  initial[f.name] = f.type === 'checkbox' ? [] : (f.type === 'file' ? null : '');
});

// ── useForm handles state preservation on validation errors automatically ──
const formData = useForm(initial);

// ── Computed helpers ───────────────────────────────────────────────────────
const errors     = computed(() => formData.errors ?? {});
const submitting = computed(() => formData.processing);
const errorCount = computed(() => Object.keys(errors.value).length);
const hasErrors  = computed(() => errorCount.value > 0);

// ── Layout helper ──────────────────────────────────────────────────────────
function fieldClass(span) {
  return (
    {
      12: 'md:col-span-12',
      6:  'md:col-span-6',
      4:  'md:col-span-4',
      3:  'md:col-span-3',
    }[span] || 'md:col-span-12'
  );
}

// ── Field handlers ─────────────────────────────────────────────────────────
function toggleCheckbox(fieldName, option, event) {
  const values = Array.isArray(formData[fieldName]) ? [...formData[fieldName]] : [];
  formData[fieldName] = event.target.checked
    ? [...values, option]
    : values.filter((v) => v !== option);
}

function onFileChange(fieldName, event) {
  formData[fieldName] = event.target.files?.[0] ?? null;
}

// ── Submit ─────────────────────────────────────────────────────────────────
function submitForm() {
  formData.post(route('forms.submit', props.form.slug), {
    preserveScroll: true,
    forceFormData: true,   // needed when sending File objects
    onSuccess: () => {
      // Reset all fields back to their initial empty values
      formData.reset();
    },
    // On validation errors, useForm automatically keeps the input values ✅
  });
}
</script>