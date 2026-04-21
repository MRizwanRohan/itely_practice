<script setup>
import { Head, Link } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import ServiceCard from '@/Components/Frontend/ServiceCard.vue';

const props = defineProps({
  services: Object,
  filters: Object,
});
</script>

<template>
  <FrontendLayout title="Our Services">
    <!-- Header Section -->
    <section class="pt-20 pb-32 px-6 lg:px-8 bg-slate-900 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-italy-green/20 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="max-w-7xl mx-auto relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">Browse All Services</h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Finding the right service for your needs has never been easier. Explore our categorized solutions.
            </p>
            
            <!-- Search Form -->
            <div class="mt-12 max-w-2xl mx-auto">
                <form class="flex flex-col sm:flex-row gap-4" method="GET" action="">
                    <input
                        name="search"
                        :value="filters.search || ''"
                        type="search"
                        placeholder="What are you looking for?"
                        class="w-full rounded-2xl border-none bg-white/10 backdrop-blur-md px-6 py-4 text-white placeholder:text-slate-500 focus:ring-2 focus:ring-italy-green transition-all shadow-xl"
                    />
                    <button type="submit" class="bg-italy-green text-white px-8 py-4 rounded-2xl font-bold hover:bg-italy-green/90 transition-all shadow-xl shadow-italy-green/20 active:scale-95">
                        Search
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-24 px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <div 
                v-if="services.data.length > 0"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10"
            >
                <ServiceCard 
                    v-for="service in services.data" 
                    :key="service.id" 
                    :service="service" 
                />
            </div>

            <!-- Empty State -->
            <div v-if="services.data.length === 0" class="text-center py-32 bg-slate-50 rounded-[4rem] border-2 border-dashed border-slate-200">
                <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-900 mb-2">No Results Found</h3>
                <p class="text-slate-500">We couldn't find any services matching '{{ filters.search }}'. Try a different keyword.</p>
            </div>

            <!-- Pagination could go here if needed -->
        </div>
    </section>
  </FrontendLayout>
</template>
