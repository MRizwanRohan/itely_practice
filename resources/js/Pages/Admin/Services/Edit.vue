<template>
  <AdminLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('admin.services.index')" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 shadow-sm hover:border-slate-300 hover:text-slate-700 transition">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </Link>
        <div>
          <h1 class="text-[1.4rem] font-bold tracking-tight text-slate-900">Edit Service</h1>
          <p class="text-sm text-slate-500">{{ props.service.name }}</p>
        </div>
      </div>
    </template>

    <div class="mx-auto max-w-4xl">
      <form @submit.prevent="submit" class="space-y-5" enctype="multipart/form-data">

        <!-- Basic Info -->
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
                :current-service-id="props.service.id"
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

        <!-- Image Section -->
        <div class="svc-card rounded-2xl p-6">
          <h2 class="mb-4 text-sm font-semibold uppercase tracking-widest text-slate-400">Service Image</h2>

          <!-- Current / New Preview -->
          <transition name="fade-up">
            <div v-if="displayImageUrl" class="mb-4 overflow-hidden rounded-xl border border-slate-200">
              <div class="relative h-48 w-full bg-slate-100">
                <img :src="displayImageUrl" alt="Service image" class="h-full w-full object-cover" />

                <!-- Badge: existing vs new -->
                <span
                  :class="[
                    'absolute left-2 top-2 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                    imageState === 'new'
                      ? 'bg-indigo-500 text-white'
                      : 'bg-slate-800/70 text-white',
                  ]"
                >
                  {{ imageState === 'new' ? 'New' : 'Current' }}
                </span>

                <!-- Remove button -->
                <button
                  type="button"
                  @click="removeImage"
                  class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-slate-600 shadow hover:bg-white hover:text-rose-600 transition"
                  :title="imageState === 'new' ? 'Cancel new image' : 'Remove image'"
                >
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>

              <!-- File info row for new uploads -->
              <div v-if="imageState === 'new'" class="flex items-center justify-between bg-indigo-50 px-4 py-2">
                <span class="truncate text-xs text-indigo-700 font-medium">{{ selectedFileName }}</span>
                <span class="ml-2 shrink-0 text-xs text-indigo-500">{{ selectedFileSize }}</span>
              </div>

              <!-- Existing image path row -->
              <div v-else class="flex items-center gap-2 bg-slate-50 px-4 py-2">
                <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="truncate font-mono text-[11px] text-slate-500">{{ props.service.image }}</span>
              </div>
            </div>
          </transition>

          <!-- Drop Zone -->
          <label
            :class="[
              'flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed py-8 px-6 text-center transition',
              isDragging
                ? 'border-indigo-400 bg-indigo-50'
                : 'border-slate-200 hover:border-indigo-300 hover:bg-slate-50',
            ]"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop"
          >
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50">
              <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
              </svg>
            </div>
            <p class="mt-2.5 text-sm font-medium text-slate-700">
              {{ displayImageUrl ? 'Upload a replacement image' : 'Drop image here or click to browse' }}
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

        <!-- Danger Zone: Remove existing -->
        <div v-if="props.service.image && imageState === 'existing'" class="svc-card rounded-2xl border-rose-100 p-6">
          <h2 class="mb-2 text-sm font-semibold uppercase tracking-widest text-slate-400">Danger Zone</h2>
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-slate-700">Remove current image</p>
              <p class="text-xs text-slate-500">The image will be deleted permanently when you save.</p>
            </div>
            <button
              type="button"
              @click="markImageForRemoval"
              class="rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-100 transition"
            >
              Remove Image
            </button>
          </div>
        </div>

        <!-- Undo removal notice -->
        <transition name="fade-up">
          <div
            v-if="imageState === 'removed'"
            class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-4 py-3"
          >
            <div class="flex items-center gap-2 text-sm text-amber-800">
              <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
              Image will be removed on save.
            </div>
            <button type="button" @click="undoRemoval" class="text-xs font-semibold text-amber-700 hover:text-amber-900 underline transition">
              Undo
            </button>
          </div>
        </transition>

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
              {{ form.processing ? 'Saving…' : 'Save Changes' }}
            </button>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ParentServiceSelector from '@/Components/Admin/Service/ParentServiceSelector.vue';
import { Ckeditor as ckeditor } from '@ckeditor/ckeditor5-vue';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import axios from 'axios';

const props = defineProps({
  service: Object,
  parents: Array,
});

const fileInput = ref(null);
const isDragging = ref(false);
const selectedFileName = ref('');
const selectedFileSize = ref('');

const imageState = ref(props.service.image ? 'existing' : 'none');

const form = useForm({
  name: props.service.name ?? '',
  parent_id: props.service.parent_id ?? '',
  content: props.service.content ?? '',
  image: null,           
  remove_image: false,   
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

const displayImageUrl = computed(() => {
  if (imageState.value === 'new') return form.image ? URL.createObjectURL(form.image) : null;
  if (imageState.value === 'existing') return '/' + props.service.image;
  return null; 
});

function applyFile(file) {
  if (!file) return;
  form.image = file;
  form.remove_image = false;
  imageState.value = 'new';
  selectedFileName.value = file.name;
  selectedFileSize.value = (file.size / 1024).toFixed(0) + ' KB';
}

function handleFileChange(e) {
  applyFile(e.target.files?.[0] ?? null);
  if (fileInput.value) fileInput.value.value = '';
}

function handleDrop(e) {
  isDragging.value = false;
  applyFile(e.dataTransfer.files?.[0] ?? null);
}

function removeImage() {
  form.image = null;
  selectedFileName.value = '';
  selectedFileSize.value = '';
  if (fileInput.value) fileInput.value.value = '';
  imageState.value = props.service.image ? 'existing' : 'none';
}

function markImageForRemoval() {
  form.remove_image = true;
  form.image = null;
  imageState.value = 'removed';
  selectedFileName.value = '';
  selectedFileSize.value = '';
  if (fileInput.value) fileInput.value.value = '';
}

function undoRemoval() {
  form.remove_image = false;
  imageState.value = props.service.image ? 'existing' : 'none';
}

function submit() {
  form.transform((data) => ({
    ...data,
    _method: 'PUT',
  })).post(route('admin.services.update', props.service.id), {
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
    min-height: 400px;
}
.fade-up-enter-active,
.fade-up-leave-active { transition: all 0.25s ease; }
.fade-up-enter-from,
.fade-up-leave-to { opacity: 0; transform: translateY(8px); }
</style>
