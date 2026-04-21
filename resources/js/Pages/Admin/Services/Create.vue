<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('admin.services.index')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 shadow-sm hover:border-slate-300 hover:text-slate-700 transition">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <div>
          <h1 class="text-[1.4rem] font-bold tracking-tight text-slate-900">New Service</h1>
          <p class="text-sm text-slate-500">Add a new service to your offering</p>
        </div>
      </div>
    </template>

    <div class="mx-auto max-w-4xl">
      <form @submit.prevent="submit" class="space-y-5" enctype="multipart/form-data">

        <!-- Name -->
        <div class="svc-card rounded-2xl p-6">
          <h2 class="mb-4 text-sm font-semibold uppercase tracking-widest text-slate-400">Basic Info</h2>

          <div class="space-y-4">
            <div>
              <label class="svc-label">Service Name <span class="text-rose-500">*</span></label>
              <input
                v-model="form.name"
                type="text"
                class="svc-input"
                placeholder="e.g. Web Design"
                :class="{ 'border-rose-400 focus:border-rose-400 focus:ring-rose-100': form.errors.name }"
              />
              <p v-if="form.errors.name" class="svc-error">{{ form.errors.name }}</p>
            </div>

            <div class="relative">
              <ParentServiceSelector
                v-model="form.parent_id"
                :parents="props.parents"
                :error="form.errors.parent_id"
                optional
              />
            </div>

            <div>
              <label class="svc-label">Long Description / Content</label>
              <div class="custom-editor">
                <ckeditor :editor="ClassicEditor" v-model="form.content" :config="editorConfig"></ckeditor>
              </div>
              <p v-if="form.errors.content" class="svc-error">{{ form.errors.content }}</p>
            </div>
          </div>
        </div>

        <!-- Image Upload -->
        <div class="svc-card rounded-2xl p-6">
          <h2 class="mb-4 text-sm font-semibold uppercase tracking-widest text-slate-400">Service Image</h2>

          <!-- Preview -->
          <transition name="fade-up">
            <div v-if="previewUrl" class="mb-4 overflow-hidden rounded-xl border border-slate-200">
              <div class="relative h-48 w-full bg-slate-100">
                <img :src="previewUrl" alt="Preview" class="h-full w-full object-cover" />
                <button
                  type="button"
                  @click="removeImage"
                  class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow hover:bg-white hover:text-rose-600 transition"
                >
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>
              <div class="flex items-center justify-between bg-slate-50 px-4 py-2">
                <span class="truncate text-xs text-slate-500">{{ selectedFileName }}</span>
                <span class="ml-2 shrink-0 text-xs text-slate-400">{{ selectedFileSize }}</span>
              </div>
            </div>
          </transition>

          <!-- Drop Zone -->
          <label
            :class="[
              'flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed py-10 px-6 text-center transition',
              isDragging
                ? 'border-indigo-400 bg-indigo-50'
                : 'border-slate-200 hover:border-indigo-300 hover:bg-slate-50',
            ]"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop"
          >
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50">
              <svg class="h-6 w-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <p class="mt-3 text-sm font-medium text-slate-700">
              {{ previewUrl ? 'Replace image' : 'Drop image here or click to browse' }}
            </p>
            <p class="mt-1 text-xs text-slate-400">JPG, PNG, GIF, SVG — max 2 MB</p>
            <input
              ref="fileInput"
              type="file"
              class="hidden"
              accept="image/jpg,image/jpeg,image/png,image/gif,image/svg+xml"
              @change="handleFileChange"
            />
          </label>
          <p v-if="form.errors.image" class="svc-error mt-2">{{ form.errors.image }}</p>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
          <Link :href="route('admin.services.index')" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition">
            ← Back to services
          </Link>
          <div class="flex items-center gap-3">
            <Link :href="route('admin.services.index')" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="svc-btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-2.5 text-sm font-semibold text-white disabled:opacity-60"
            >
              <svg v-if="form.processing" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
              </svg>
              {{ form.processing ? 'Saving…' : 'Create Service' }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ParentServiceSelector from '@/Components/Admin/Service/ParentServiceSelector.vue';
import { Ckeditor as ckeditor } from '@ckeditor/ckeditor5-vue';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import axios from 'axios';

const props = defineProps({
  parents: Array,
});

const fileInput = ref(null);
const previewUrl = ref(null);
const selectedFileName = ref('');
const selectedFileSize = ref('');
const isDragging = ref(false);

const form = useForm({
  name: '',
  parent_id: '',
  content: '',
  image: null,
});

class MyUploadAdapter {
    constructor(loader) {
        this.loader = loader;
    }
    upload() {
        return this.loader.file
            .then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);
                axios.post(route('admin.pages.upload-image'), data, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => resolve({ default: response.data.url }))
                .catch(error => reject(error.response?.data?.message || 'Upload failed'));
            }));
    }
    abort() { }
}

function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return new MyUploadAdapter(loader);
    };
}

const editorConfig = {
    extraPlugins: [MyCustomUploadAdapterPlugin],
    toolbar: {
        items: [
            'heading', '|',
            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
            'outdent', 'indent', '|',
            'imageUpload', 'blockQuote', 'insertTable', 'mediaEmbed', 'undo', 'redo'
        ]
    }
};

function applyFile(file) {
  if (!file) return;
  form.image = file;
  selectedFileName.value = file.name;
  selectedFileSize.value = (file.size / 1024).toFixed(0) + ' KB';
  if (previewUrl.value?.startsWith('blob:')) URL.revokeObjectURL(previewUrl.value);
  previewUrl.value = URL.createObjectURL(file);
}

function handleFileChange(e) {
  applyFile(e.target.files?.[0] ?? null);
}

function handleDrop(e) {
  isDragging.value = false;
  applyFile(e.dataTransfer.files?.[0] ?? null);
}

function removeImage() {
  if (previewUrl.value?.startsWith('blob:')) URL.revokeObjectURL(previewUrl.value);
  previewUrl.value = null;
  form.image = null;
  selectedFileName.value = '';
  selectedFileSize.value = '';
  if (fileInput.value) fileInput.value.value = '';
}

function submit() {
  form.post(route('admin.services.store'), {
    preserveScroll: true,
    forceFormData: true,
  });
}
</script>

<style scoped>
.svc-label {
  @apply mb-1.5 block text-sm font-semibold text-slate-700;
}
.svc-input {
  @apply block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100;
}
.svc-error {
  @apply mt-1.5 text-xs text-rose-500;
}
.svc-card {
  background: #fff;
  border: 1px solid #e8eaee;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 1px 8px rgba(0,0,0,0.03);
}
.svc-btn-primary {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  transition: all 0.2s;
}
.svc-btn-primary:hover:not(:disabled) {
  background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
  box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);
  transform: translateY(-1px);
}
.custom-editor :deep(.ck-editor__editable) {
    min-height: 300px;
}
.fade-up-enter-active,
.fade-up-leave-active { transition: all 0.25s ease; }
.fade-up-enter-from,
.fade-up-leave-to { opacity: 0; transform: translateY(8px); }
</style>
