<template>
  <div class="space-y-2">
    <slot name="before" />
    <div class="group flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-3 hover:border-indigo-200 hover:shadow-sm transition-all duration-200">
      <div class="flex items-center gap-4">
        <!-- Drag Handle -->
        <div class="drag-handle cursor-grab active:cursor-grabbing text-slate-300 hover:text-indigo-400 transition-colors">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
          </svg>
        </div>

        <!-- Service Image -->
        <div class="relative h-12 w-12 shrink-0 overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200 shadow-inner">
          <img
            v-if="service.image"
            :src="`/${service.image}`"
            :alt="service.name"
            class="h-full w-full object-cover"
          />
          <div v-else class="flex h-full w-full items-center justify-center bg-slate-50">
            <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
        </div>

        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-2">
            <h4 class="truncate text-sm font-bold text-slate-900">{{ service.name }}</h4>
            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-500 ring-1 ring-inset ring-slate-200/50">{{ service.slug }}</span>
          </div>
          <p v-if="service.content" class="mt-0.5 truncate text-xs text-slate-500 max-w-[300px]">{{ service.content }}</p>
        </div>
      </div>

      <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
        <button
          type="button"
          @click="$emit('edit', service.id)"
          class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 hover:border-indigo-200 hover:text-indigo-600 hover:bg-indigo-50 transition-all shadow-sm"
          title="Edit Service"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </button>
        <button
          type="button"
          @click="$emit('delete', service)"
          class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-400 hover:border-rose-200 hover:text-rose-600 hover:bg-rose-50 transition-all shadow-sm"
          title="Delete Service"
        >
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </button>
      </div>
    </div>

    <div v-if="localChildren.length" class="relative ml-6 space-y-2 mt-2">
      <!-- Connection line -->
      <div class="absolute -left-3 top-0 h-full w-px bg-slate-200"></div>
      
      <draggable
        v-model="localChildren"
        @change="onDragChange"
        item-key="id"
        class="space-y-2"
        handle=".drag-handle"
      >
        <template #item="{ element: child }">
          <ServiceTreeItem
            :service="child"
            :all-services="allServices"
            :level="level + 1"
            @edit="$emit('edit', $event)"
            @delete="$emit('delete', $event)"
            @reorder="$emit('reorder', $event)"
            class="relative"
          >
            <template #before>
               <div class="absolute -left-3 top-6 h-px w-3 bg-slate-200"></div>
            </template>
          </ServiceTreeItem>
        </template>
      </draggable>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import draggable from 'vuedraggable';
import ServiceTreeItem from './ServiceTreeItem.vue';

const props = defineProps({
  service: {
    type: Object,
    required: true,
  },
  allServices: {
    type: Array,
    required: true,
  },
  level: {
    type: Number,
    default: 0,
  },
});

const emits = defineEmits(['edit', 'delete', 'reorder']);

const localChildren = ref([]);

function getChildren() {
  return props.allServices
    .filter((item) => item.parent_id === props.service.id)
    .sort((a, b) => a.order - b.order);
}

watch(() => props.allServices, () => {
  localChildren.value = getChildren();
}, { immediate: true });

function onDragChange() {
  const updatedList = localChildren.value.map((child, index) => ({
    id: child.id,
    order: index,
  }));
  emits('reorder', updatedList);
}
</script>

<style scoped>
.pl-4 {
  padding-left: 1rem;
}
</style>
