<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import { reactive, computed, ref } from 'vue';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import ServiceCard from '@/Components/Frontend/ServiceCard.vue';

const props = defineProps({
  service: Object,
});

const activeForm = computed(() => props.service.forms?.[0] || null);
const formState = reactive({});
const errors = reactive({});
const isSubmitting = ref(false);

if (activeForm.value) {
  activeForm.value.fields.forEach((field) => {
    if (field.type === 'checkbox') {
      formState[field.name] = [];
    } else {
      formState[field.name] = '';
    }
  });
}

function fieldClass(span) {
  const mapping = {
    12: 'md:col-span-12',
    6: 'md:col-span-6',
    4: 'md:col-span-4',
    3: 'md:col-span-3',
  };
  return mapping[span] || 'md:col-span-12';
}

function toggleCheckbox(fieldName, option, event) {
  const value = formState[fieldName] || [];
  if (event.target.checked) {
    formState[fieldName] = [...value, option];
  } else {
    formState[fieldName] = value.filter((item) => item !== option);
  }
}

function onFileChange(fieldName, event) {
  const file = event.target.files && event.target.files[0];
  formState[fieldName] = file || null;
}

function submitForm() {
  if (!activeForm.value || isSubmitting.value) {
    return;
  }

  isSubmitting.value = true;
  const formData = new FormData();

  Object.entries(formState).forEach(([key, value]) => {
    if (Array.isArray(value)) {
      value.forEach((item) => formData.append(`${key}[]`, item));
      return;
    }

    if (value instanceof File) {
      formData.append(key, value);
      return;
    }

    formData.append(key, value ?? '');
  });

  Inertia.post(route('forms.submit', activeForm.value.slug), formData, {
    preserveScroll: true,
    onSuccess: () => {
        // Reset formState
        activeForm.value.fields.forEach((field) => {
            if (field.type === 'checkbox') {
                formState[field.name] = [];
            } else {
                formState[field.name] = '';
            }
        });
        // Clear errors
        Object.keys(errors).forEach(key => delete errors[key]);
    },
    onFinish: () => { isSubmitting.value = false; },
    onError(serverErrors) {
      Object.assign(errors, serverErrors);
    },
  });
}
</script>

<template>
  <FrontendLayout :title="service.name">
    <!-- Hero Header -->
    <section class="relative py-24 bg-slate-900 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img v-if="service.image" :src="service.image" class="w-full h-full object-cover blur-sm" />
            <div class="absolute inset-0 bg-slate-900/80"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-6 lg:px-8">
            <nav class="flex gap-2 text-sm text-slate-400 mb-8 font-medium">
                <Link href="/" class="hover:text-white transition-colors">Home</Link>
                <span>/</span>
                <Link :href="route('services.index')" class="hover:text-white transition-colors">Services</Link>
                <span>/</span>
                <span class="text-italy-green">{{ service.name }}</span>
            </nav>

            <div class="max-w-3xl space-y-6">
                <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight">
                    {{ service.name }}
                </h1>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-24 px-6 lg:px-8 bg-white">
        <div class="container mx-auto space-y-32">

            <div class="text-center">
                <p class="text-lg text-slate-500 leading-relaxed">
                    {{ service.content }}
                </p>
            </div>
            
            <!-- Form Section (Top) -->
            <div v-if="activeForm" class="relative">
                <div class="bg-white rounded-[3rem] border border-slate-100 shadow-2xl p-8 md:p-16 relative overflow-hidden">
                    <!-- Background Decor -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-italy-green/10 rounded-full -translate-y-1/2 translate-x-1/2 opacity-50"></div>
                    
                    <div class="relative z-10">
                        <div class="mb-12 text-center max-w-2xl mx-auto">
                            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">{{ activeForm.name }}</h2>
                            <p class="text-slate-500 leading-relaxed text-lg">
                                Fill in the details below to request this service. Our team will contact you shortly.
                            </p>
                        </div>

                        <form @submit.prevent="submitForm" class="space-y-8">
                            <div class="grid gap-6 md:grid-cols-12">
                                <template v-for="field in activeForm.fields" :key="field.id">
                                    <div :class="fieldClass(field.column_span)">
                                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 px-1">
                                            {{ field.label }}
                                            <span v-if="field.is_required" class="text-rose-500 ml-1 font-bold">*</span>
                                        </label>

                                        <!-- Input Types -->
                                        <template v-if="['text', 'email', 'number'].includes(field.type)">
                                            <input
                                                :type="field.type"
                                                v-model="formState[field.name]"
                                                :placeholder="field.placeholder"
                                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-italy-green focus:bg-white focus:ring-0 shadow-sm"
                                            />
                                        </template>

                                        <template v-else-if="field.type === 'textarea'">
                                            <textarea
                                                v-model="formState[field.name]"
                                                :placeholder="field.placeholder"
                                                rows="4"
                                                class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-italy-green focus:bg-white focus:ring-0 shadow-sm"
                                            />
                                        </template>

                                        <template v-else-if="field.type === 'select'">
                                            <select v-model="formState[field.name]" class="block w-full rounded-2xl border-slate-100 bg-slate-50 px-6 py-4 text-sm text-slate-900 transition-all focus:border-italy-green focus:bg-white focus:ring-0 shadow-sm">
                                                <option value="">Select option</option>
                                                <option v-for="option in field.options" :key="option" :value="option">{{ option }}</option>
                                            </select>
                                        </template>

                                        <template v-else-if="field.type === 'radio'">
                                            <div class="p-6 bg-slate-50 rounded-2xl space-y-4 shadow-sm">
                                                <label v-for="option in field.options" :key="option" class="flex items-center gap-4 text-sm text-slate-700 cursor-pointer group">
                                                    <input type="radio" :name="field.name" :value="option" v-model="formState[field.name]" class="h-5 w-5 border-slate-200 text-italy-green focus:ring-italy-green" />
                                                    <span class="group-hover:text-slate-900 transition-colors">{{ option }}</span>
                                                </label>
                                            </div>
                                        </template>

                                        <template v-else-if="field.type === 'checkbox'">
                                            <div class="p-6 bg-slate-50 rounded-2xl space-y-4 shadow-sm">
                                                <label v-for="option in field.options" :key="option" class="flex items-center gap-4 text-sm text-slate-700 cursor-pointer group">
                                                    <input type="checkbox" :value="option" @change="toggleCheckbox(field.name, option, $event)" :checked="Array.isArray(formState[field.name]) && formState[field.name].includes(option)" class="h-5 w-5 rounded border-slate-200 text-italy-green focus:ring-italy-green" />
                                                    <span class="group-hover:text-slate-900 transition-colors">{{ option }}</span>
                                                </label>
                                            </div>
                                        </template>

                                        <template v-else-if="field.type === 'file'">
                                            <div class="relative h-40 w-full border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50 hover:bg-slate-100 transition-colors flex flex-col items-center justify-center p-6 cursor-pointer overflow-hidden shadow-sm">
                                                <input type="file" @change="onFileChange(field.name, $event)" class="absolute inset-0 opacity-0 cursor-pointer z-10" />
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                                    {{ formState[field.name] ? formState[field.name].name : 'Click or Drag File' }}
                                                </span>
                                            </div>
                                        </template>

                                        <p v-if="errors[field.name]" class="mt-2 text-xs font-bold text-rose-500 px-1">{{ errors[field.name] }}</p>
                                    </div>
                                </template>
                            </div>

                            <div class="pt-8 flex justify-center">
                                <button 
                                    type="submit" 
                                    :disabled="isSubmitting"
                                    class="w-full md:w-auto md:min-w-[300px] inline-flex items-center justify-center gap-4 rounded-2xl bg-italy-green px-10 py-5 text-lg font-bold text-white shadow-xl shadow-italy-green/30 hover:bg-italy-green/90 transition-all active:scale-95 disabled:opacity-70"
                                >
                                    <svg v-if="isSubmitting" class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    {{ isSubmitting ? 'Sending Request...' : 'Submit Now' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Secure Badge -->
                <div class="mt-8 flex items-center justify-center gap-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-xs font-bold uppercase tracking-widest">End-to-End Encrypted Secure Submission</span>
                </div>
            </div>

            <!-- <div v-else class="p-16 bg-slate-50 rounded-[3rem] text-center border-2 border-dashed border-slate-200">
                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No Form Required</h3>
                <p class="text-slate-500 max-w-md mx-auto">This service is strictly informative or does not require data submission at this phase.</p>
            </div> -->

            <!-- Sub-services Section (Bottom) -->
            <div v-if="service.children && service.children.length > 0" class="pt-16 border-t border-slate-100">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div class="space-y-2">
                        <span class="text-italy-green font-bold tracking-[0.2em] uppercase text-xs">More to explore</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">Available Sub-services</h2>
                    </div>
                    <span class="px-5 py-2 bg-slate-100 rounded-full text-xs font-bold text-slate-600 uppercase tracking-widest">
                        {{ service.children.length }} Options Found
                    </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <ServiceCard 
                        v-for="child in service.children" 
                        :key="child.id" 
                        :service="child" 
                    />
                </div>
            </div>
        </div>
    </section>
  </FrontendLayout>
</template>
