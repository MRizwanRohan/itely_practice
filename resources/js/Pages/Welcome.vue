<script setup>
import { Head, Link } from '@inertiajs/vue3';
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import HeroSlider from '@/Components/Frontend/HeroSlider.vue';
import ServiceCard from '@/Components/Frontend/ServiceCard.vue';

defineProps({
    services: Array,
    sliders: Array,
});
</script>

<template>
    <Head title="Premium Services Gateway" />
    <FrontendLayout>
        <!-- Hero Section -->
        <HeroSlider :sliders="sliders" />

        <!-- Services Section -->
        <section class="py-32 px-6 lg:px-8 bg-white relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[600px] h-[600px] bg-italy-green/10 rounded-full blur-3xl opacity-50"></div>
            <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[600px] h-[600px] bg-italy-red/10 rounded-full blur-3xl opacity-50"></div>

            <div class="max-w-7xl mx-auto relative">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-20">
                    <div class="max-w-2xl space-y-4">
                        <span class="text-italy-green font-bold tracking-[0.2em] uppercase text-xs">Our Expertise</span>
                        <h2 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight">
                            Explore our wide range of <span class="text-italy-green">Premium Services</span>
                        </h2>
                        <p class="text-slate-500 text-lg leading-relaxed">
                            We provide tailored solutions to help your business thrive in the digital age. Choose a service to learn more.
                        </p>
                    </div>
                    <Link 
                        :href="route('services.index')"
                        class="inline-flex items-center gap-3 px-8 py-4 bg-italy-red text-white rounded-2xl font-bold hover:bg-italy-red/90 transition-all shadow-xl shadow-italy-red/20 active:scale-95 group"
                    >
                        View All Services
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>

                <!-- Services Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <ServiceCard 
                        v-for="service in services" 
                        :key="service.id" 
                        :service="service" 
                    />
                </div>

                <!-- Empty State -->
                <div v-if="services.length === 0" class="text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
                    <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">No Services Available</h3>
                    <p class="text-slate-500">Check back later for new offerings.</p>
                </div>
            </div>
        </section>

<!-- CTA Section -->
<section class="py-40 px-6 lg:px-8">
    <div class="max-w-5xl mx-auto relative">

        <!-- Outer ambient glow -->
        <div class="absolute inset-0 -z-10 blur-3xl opacity-30 rounded-[4rem]"
             style="background: radial-gradient(ellipse at 60% 50%, #c8102e 0%, transparent 70%)">
        </div>

        <div class="bg-italy-green rounded-[3rem] p-12 md:p-20 relative overflow-hidden">

            <!-- Background layers -->
            <div class="absolute inset-0">
                <!-- Grid texture -->
                <div class="absolute inset-0 opacity-[0.04]"
                     style="background-image: linear-gradient(rgba(255,255,255,.6) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.6) 1px, transparent 1px); background-size: 40px 40px;">
                </div>
                <!-- Red orb top-right -->
                <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full bg-italy-red/20 blur-[80px]"></div>
                <!-- Subtle white orb bottom-left -->
                <div class="absolute -bottom-10 -left-10 w-72 h-72 rounded-full bg-white/5 blur-[60px]"></div>
                <!-- Diagonal shine streak -->
                <div class="absolute top-0 left-1/4 w-px h-full bg-gradient-to-b from-transparent via-white/10 to-transparent rotate-[25deg] origin-top scale-y-150"></div>
            </div>

            <!-- Floating badge -->
            <div class="absolute top-8 right-10 hidden md:flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur-sm rounded-full px-4 py-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-white/80 text-xs font-medium tracking-wide">500+ Active Businesses</span>
            </div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col items-center text-center space-y-8">

                <!-- Eyebrow label -->
                <div class="inline-flex items-center gap-2 bg-italy-red/20 border border-italy-red/30 rounded-full px-5 py-2">
                    <span class="text-italy-red text-sm font-semibold tracking-widest uppercase">Start Today</span>
                </div>

                <!-- Heading -->
                <h2 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white leading-[1.05] tracking-tight max-w-3xl">
                    Transform your
                    <span class="relative inline-block">
                        <span class="relative z-10 text-italy-red">Business</span>
                        <!-- Underline accent -->
                        <span class="absolute -bottom-1 left-0 w-full h-1 bg-italy-red/40 rounded-full"></span>
                    </span>
                    <br class="hidden md:block" />
                    Experience.
                </h2>

                <!-- Subtext -->
                <p class="text-white/50 text-base md:text-lg max-w-xl leading-relaxed">
                    Join hundreds of satisfied clients who trust our platform for
                    seamless service management — zero complexity, full control.
                </p>

                <!-- Stats row -->
                <div class="flex items-center gap-8 pt-2">
                    <div class="text-center">
                        <p class="text-white text-2xl font-bold">500+</p>
                        <p class="text-white/40 text-xs uppercase tracking-wider mt-0.5">Clients</p>
                    </div>
                    <div class="w-px h-8 bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-white text-2xl font-bold">99.9%</p>
                        <p class="text-white/40 text-xs uppercase tracking-wider mt-0.5">Uptime</p>
                    </div>
                    <div class="w-px h-8 bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-white text-2xl font-bold">4.9★</p>
                        <p class="text-white/40 text-xs uppercase tracking-wider mt-0.5">Rating</p>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
                    <Link
                        :href="route('register')"
                        class="group relative inline-flex items-center gap-3 px-8 py-4 bg-italy-red text-white rounded-2xl font-bold text-base overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-italy-red/40 hover:-translate-y-0.5 active:scale-95"
                    >
                        <!-- Button shine on hover -->
                        <span class="absolute inset-0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-500 bg-gradient-to-r from-transparent via-white/15 to-transparent skew-x-12"></span>
                        <span class="relative">Get Started for Free</span>
                        <svg class="relative w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </Link>
                    <Link
                        :href="route('login')"
                        class="inline-flex items-center gap-2 px-8 py-4 text-white/60 hover:text-white text-sm font-medium transition-colors duration-200"
                    >
                        Already have an account?
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </Link>
                </div>

                <!-- Trust line -->
                <p class="text-white/25 text-xs tracking-wide">
                    No credit card required &nbsp;·&nbsp; Cancel anytime &nbsp;·&nbsp; Free forever plan
                </p>

            </div>
        </div>
    </div>
</section>
    </FrontendLayout>
</template>

<style scoped>
/* Page specific smooth scrolling */
html {
    scroll-behavior: smooth;
}
</style>
