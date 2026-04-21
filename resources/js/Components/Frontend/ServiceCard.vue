<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    service: Object,
});
</script>

<template>
    <div class="group relative bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-italy-green/20 transition-all duration-500 hover:-translate-y-2">
        <!-- Image Section -->
        <div class="aspect-[4/3] overflow-hidden relative">
            <Link :href="route('services.show', service.slug)">
            <img 
                :src="service.image || '/images/placeholder-service.jpg'" 
                :alt="service.name"
                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
            />
            </Link>
            <!-- <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div> -->
            
            <!-- Badge if it has sub-services -->
            <div v-if="service.all_children_count > 0" class="absolute top-4 left-4">
                <span class="px-3 py-1.5 bg-white/90 backdrop-blur-md rounded-full text-[10px] font-bold text-slate-900 uppercase tracking-widest shadow-sm">
                    {{ service.all_children_count }} Sub-services
                </span>
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-8 space-y-4">
            <Link :href="route('services.show', service.slug)">
            <h3 class="text-xl font-bold text-slate-900 group-hover:text-italy-green transition-colors duration-300">
                {{ service.name }}
            </h3>
            </Link>
            <p class="text-slate-500 text-sm leading-relaxed line-clamp-2">
                {{ service.content }}
            </p>
            
            <div class="pt-4 flex items-center justify-between">
                <Link 
                    :href="route('services.show', service.slug)"
                    class="inline-flex items-center gap-2 text-sm font-bold text-italy-green hover:text-italy-red transition-colors group/btn"
                >
                    Explore Service
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover/btn:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </Link>
                
                <!-- <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.5 4.5L21.75 7.5" />
                    </svg>
                </div> -->
            </div>
        </div>
    </div>
</template>
