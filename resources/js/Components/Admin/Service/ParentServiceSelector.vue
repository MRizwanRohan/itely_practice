<template>
  <div>
    <label class="svc-label">
      Parent Service
      <span v-if="optional" class="text-slate-400">(optional)</span>
    </label>

    <!-- Selected Display / Toggle Button -->
    <button
      type="button"
      @click="isOpen = !isOpen"
      :class="[
        'w-full flex items-center justify-between rounded-xl border px-4 py-2.5 text-sm text-left transition',
        isOpen
          ? 'border-indigo-400 bg-indigo-50'
          : 'border-slate-200 bg-white hover:border-indigo-300',
        errorClass
      ]"
    >
      <span :class="modelValue ? 'text-slate-800 font-medium' : 'text-slate-400'">
        {{ selectedParentName || 'No parent selected' }}
      </span>
      <svg 
        :class="['h-4 w-4 text-slate-400 transition', isOpen && 'rotate-180']" 
        fill="none" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
      </svg>
    </button>

    <!-- Dropdown Tree -->
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0 translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 translate-y-1"
    >
      <div
        v-show="isOpen"
        class="absolute z-50 mt-2 w-full max-w-sm rounded-xl border border-slate-200 bg-white shadow-lg"
      >
        <!-- Clear Selection Option -->
        <button
          type="button"
          @click="selectParent(null)"
          :class="[
            'flex w-full items-center gap-3 px-4 py-3 text-sm hover:bg-slate-50 transition border-b border-slate-100',
            !modelValue && 'bg-indigo-50 text-indigo-700 font-medium'
          ]"
        >
          <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
          <span>No parent</span>
        </button>

        <!-- Tree Items -->
        <div class="max-h-80 overflow-y-auto">
          <template v-for="parent in rootParents" :key="parent.id">
            <ParentServiceItem
              :item="parent"
              :model-value="modelValue"
              :all-parents="parents"
              :current-service-id="currentServiceId"
              @select="selectParent"
            />
          </template>

          <!-- Empty state -->
          <div v-if="!rootParents.length" class="px-4 py-8 text-center">
            <svg class="mx-auto h-8 w-8 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <p class="text-sm text-slate-500">No parent services available</p>
          </div>
        </div>
      </div>
    </transition>

    <!-- Error Message -->
    <p v-if="error" class="svc-error">{{ error }}</p>

    <!-- Click outside to close -->
    <div
      v-if="isOpen"
      class="fixed inset-0 z-40"
      @click="isOpen = false"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import ParentServiceItem from './ParentServiceItem.vue';

const props = defineProps({
  modelValue: [String, Number, null],
  parents: Array,
  error: String,
  optional: { type: Boolean, default: true },
  currentServiceId: [String, Number],
  position: { type: String, default: 'bottom' },
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);

const rootParents = computed(() => {
  return props.parents?.filter(p => !p.parent_id) ?? [];
});

const selectedParentName = computed(() => {
  return props.parents?.find(p => p.id === props.modelValue)?.name ?? null;
});

const errorClass = computed(() => {
  return props.error ? 'border-rose-400 focus:border-rose-400 focus:ring-rose-100' : '';
});

function selectParent(id) {
  emit('update:modelValue', id);
  isOpen.value = false;
}
</script>

<style scoped>
.svc-label {
  @apply mb-1.5 block text-sm font-semibold text-slate-700;
}

.svc-error {
  @apply mt-1.5 text-xs text-rose-500;
}
</style>
