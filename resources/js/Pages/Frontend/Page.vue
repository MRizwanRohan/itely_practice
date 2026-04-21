<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    page: Object
});
</script>

<template>
    <Head :title="page.title" />

    <FrontendLayout>
        <div class="py-16 bg-white">
            <div class="mx-auto max-w-4xl px-6 lg:px-8">
                <!-- Page Header -->
                <div class="text-center mb-16">
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                        {{ page.title }}
                    </h1>
                    <div class="mt-4 h-1 w-20 bg-italy-green mx-auto rounded-full"></div>
                </div>

                <!-- Page Content -->
                <div class="pro_content prose prose-indigo prose-lg max-w-none text-slate-600" v-html="page.content">
                </div>
            </div>
        </div>
    </FrontendLayout>
</template>

<style>
.pro_content h2 {
    color: #0f172a;
    font-weight: 700;
    font-size: 1.875rem;
    margin-top: 2rem;
    margin-bottom: 1rem;
}
.pro_content p {
    margin-bottom: 1.5rem;
    line-height: 1.75;
}
.pro_content ul {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1.5rem;
}
.pro_content li {
    margin-bottom: 0.5rem;
}
</style>
