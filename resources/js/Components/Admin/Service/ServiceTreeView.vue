<template>
  <div class="service-tree">
    <draggable
      v-model="localServices"
      @change="onDragChange"
      item-key="id"
      class="space-y-4"
      handle=".drag-handle"
    >
      <template #item="{ element: service }">
        <ServiceTreeItem
          :service="service"
          :all-services="services"
          :level="0"
          @delete="$emit('delete', $event)"
          @edit="$emit('edit', $event)"
          @reorder="onChildReorder"
        />
      </template>
    </draggable>

    <div v-if="!localServices.length" class="py-20 text-center rounded-3xl border-2 border-dashed border-slate-100 bg-slate-50/50">
      <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 mb-4">
        <svg class="h-8 w-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
      </div>
      <h3 class="text-lg font-bold text-slate-900">No services yet</h3>
      <p class="mt-1 text-sm text-slate-500">Get started by creating your first service offering.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import draggable from 'vuedraggable';
import { router } from '@inertiajs/vue3';
import ServiceTreeItem from './ServiceTreeItem.vue';

const props = defineProps({
  services: {
    type: Array,
    required: true,
  },
});

const emits = defineEmits(['delete', 'edit']);

const localServices = ref([]);

// Filter and sort root services
function getRootServices() {
  return props.services
    .filter(service => service.parent_id === null)
    .sort((a, b) => a.order - b.order);
}

watch(() => props.services, () => {
  localServices.value = getRootServices();
}, { immediate: true });

function onDragChange() {
  const updatedServices = localServices.value.map((s, index) => ({
    id: s.id,
    order: index
  }));
  
  submitReorder(updatedServices);
}

function onChildReorder(payload) {
  submitReorder(payload);
}

function submitReorder(updatedList) {
  router.post(route('admin.services.reorder'), {
    services: updatedList
  }, {
    preserveScroll: true,
    preserveState: true
  });
}
</script>

<style scoped>
.service-tree {
  font-size: 0.875rem;
}
</style>
