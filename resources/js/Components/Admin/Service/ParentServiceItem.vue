<template>
  <div>
    <!-- Item Row -->
    <button
      type="button"
      @click="toggleExpanded"
      :class="[
        'flex w-full items-center gap-2 px-4 py-2.5 text-sm text-left hover:bg-slate-50 transition',
        isSelected && 'bg-indigo-50',
      ]"
    >
      <!-- Toggle Icon (only if has children) -->
      <svg
        v-if="hasChildren"
        :class="['h-4 w-4 shrink-0 text-slate-400 transition', expanded && 'rotate-90']"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
      </svg>

      <!-- Spacer if no children -->
      <div v-else class="h-4 w-4 shrink-0" />

      <!-- Radio button / Selection indicator -->
      <div
        :class="[
          'h-4 w-4 rounded-full border-2 flex items-center justify-center shrink-0',
          isSelected
            ? 'border-indigo-500 bg-indigo-500'
            : 'border-slate-300 hover:border-indigo-400'
        ]"
      >
        <svg
          v-if="isSelected"
          class="h-2.5 w-2.5 text-white"
          fill="currentColor"
          viewBox="0 0 20 20"
        >
          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
        </svg>
      </div>

      <!-- Service Details -->
      <div class="flex-1 min-w-0">
        <p :class="['text-sm font-medium truncate', isSelected ? 'text-indigo-700' : 'text-slate-800']">
          {{ item.name }}
        </p>
        <p v-if="item.content" class="text-xs text-slate-400 truncate">
          {{ item.content }}
        </p>
      </div>

      <!-- Badge: Child Count -->
      <span v-if="hasChildren" class="ml-2 shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
        {{ childCount }}
      </span>
    </button>

    <!-- Children (Nested) -->
    <transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0 max-h-0"
      enter-to-class="opacity-100 max-h-96"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 max-h-96"
      leave-to-class="opacity-0 max-h-0"
    >
      <div v-show="expanded" class="border-l border-slate-200 ml-2">
        <template v-for="child in children" :key="child.id">
          <ParentServiceItem
            :item="child"
            :model-value="modelValue"
            :all-parents="allParents"
            :current-service-id="currentServiceId"
            :depth="(depth || 0) + 1"
            @select="$emit('select', $event)"
          />
        </template>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  item: Object,
  modelValue: [String, Number, null],
  allParents: Array,
  currentServiceId: [String, Number],
  depth: { type: Number, default: 0 },
});

const emit = defineEmits(['select']);

const expanded = ref(true);

const children = computed(() => {
  return props.allParents?.filter(p => p.parent_id === props.item.id) ?? [];
});

const hasChildren = computed(() => children.value.length > 0);

const childCount = computed(() => {
  const countRecursive = (id) => {
    const direct = props.allParents?.filter(p => p.parent_id === id).length ?? 0;
    const fromChildren = props.allParents?.reduce((sum, child) => {
      return child.parent_id === id ? sum + countRecursive(child.id) : sum;
    }, 0) ?? 0;
    return direct + fromChildren;
  };
  return countRecursive(props.item.id);
});

const isSelected = computed(() => props.modelValue === props.item.id);

function toggleExpanded() {
  if (hasChildren.value) {
    expanded.value = !expanded.value;
  }
  emit('select', props.item.id);
}
</script>
