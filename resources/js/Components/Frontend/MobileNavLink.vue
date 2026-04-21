<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    service: Object,
    depth: {
        type: Number,
        default: 0
    }
});

const emit = defineEmits(['close']);

const isOpen = ref(false);
const toggle = () => {
    isOpen.value = !isOpen.value;
};
</script>

<template>
    <div class="w-full">
        <div 
            class="flex items-center justify-between p-4 hover:bg-slate-50 transition-colors rounded-xl"
            :style="{ paddingLeft: (depth * 1.5 + 1) + 'rem' }"
        >
            <Link 
                :href="route('services.show', service.slug)"
                class="text-lg font-semibold text-slate-900 flex-grow"
                @click="$emit('close')"
            >
                {{ service.name }}
            </Link>
            
            <button 
                v-if="service.all_children && service.all_children.length > 0"
                @click="toggle"
                class="p-2 rounded-xl bg-white border border-slate-100 text-slate-400 shadow-sm ml-2"
            >
                <svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    :class="['h-5 w-5 transition-transform duration-300', isOpen ? 'rotate-180' : '']" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>
        
        <!-- Recursive Children -->
        <div 
            v-if="isOpen && service.all_children && service.all_children.length > 0"
            class="bg-slate-50/50 rounded-xl mt-1 space-y-1 overflow-hidden"
        >
            <MobileNavLink 
                v-for="child in service.all_children" 
                :key="child.id"
                :service="child"
                :depth="depth + 1"
                @close="$emit('close')"
            />
        </div>
    </div>
</template>
