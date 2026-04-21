<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    submissions: Array,
    stats: Object,
});

const displayStats = [
    { name: 'Total Requests', value: props.stats.total_requests, icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', color: 'indigo' },
    { name: 'Active Services', value: props.stats.active_services, icon: 'M13 10V3L4 14h7v7l9-11h-7z', color: 'emerald' },
    { name: 'Notifications', value: props.stats.notifications, icon: 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', color: 'amber' },
];

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};
</script>

<template>
    <Head title="Client Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 tracking-tight">
                        Welcome back, {{ $page.props.auth.user.name.split(' ')[0] }}!
                    </h2>
                    <p class="text-slate-500 mt-1">Here's what's happening with your service requests.</p>
                </div>
                <Link 
                    :href="route('services.index')" 
                    class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-95"
                >
                    Request New Service
                </Link>
            </div>
        </template>

        <div class="py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto space-y-10">
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="stat in displayStats" :key="stat.name" class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group">
                        <div class="flex items-center justify-between mb-6">
                            <div :class="[
                                'w-14 h-14 rounded-2xl flex items-center justify-center transition-colors',
                                stat.color === 'indigo' ? 'bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white' : '',
                                stat.color === 'emerald' ? 'bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white' : '',
                                stat.color === 'amber' ? 'bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white' : '',
                            ]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="stat.icon" />
                                </svg>
                            </div>
                            <span class="text-3xl font-black text-slate-900">{{ stat.value }}</span>
                        </div>
                        <h3 class="text-slate-500 font-bold uppercase tracking-widest text-xs">{{ stat.name }}</h3>
                    </div>
                </div>

                <!-- Main Section -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    
                    <!-- Submissions Table -->
                    <div class="lg:col-span-2 bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden">
                        <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-xl font-bold text-slate-900">Recent Submissions</h3>
                            <Link :href="route('dashboard')" class="text-indigo-600 font-bold text-sm hover:underline">View all</Link>
                        </div>
                        
                        <div class="p-8">
                            <div v-if="submissions.length > 0" class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50">
                                            <th class="pb-6 px-4">Service</th>
                                            <th class="pb-6 px-4">Form</th>
                                            <th class="pb-6 px-4">Submitted At</th>
                                            <th class="pb-6 px-4 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        <tr v-for="submission in submissions" :key="submission.id" class="group hover:bg-slate-50 transition-colors">
                                            <td class="py-6 px-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-12 h-12 rounded-2xl overflow-hidden bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-sm border border-slate-50">
                                                        <img 
                                                            v-if="submission.form?.service?.image" 
                                                            :src="'/' + submission.form.service.image" 
                                                            class="w-full h-full object-cover"
                                                            alt="Service"
                                                        >
                                                        <span v-else>{{ submission.form?.service?.name?.charAt(0) || 'S' }}</span>
                                                    </div>
                                                    <span class="font-bold text-slate-900 tracking-tight">{{ submission.form?.service?.name || 'Service' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-6 px-4 text-sm text-slate-600">{{ submission.form?.name }}</td>
                                            <td class="py-6 px-4 text-sm text-slate-500">{{ formatDate(submission.created_at) }}</td>
                                            <td class="py-6 px-4 text-right text-xs">
                                                <span class="px-3 py-1.5 bg-amber-50 text-amber-600 font-bold rounded-full uppercase tracking-widest">
                                                    Pending
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Empty State -->
                            <div v-else class="text-center py-20 bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200">
                                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold text-slate-900 mb-2">No Requests Yet</h4>
                                <p class="text-slate-500 max-w-sm mx-auto mb-8">You haven't submitted any service requests. Start by exploring our services.</p>
                                <Link :href="route('services.index')" class="inline-flex py-3 px-8 bg-white border border-slate-200 rounded-xl font-bold text-slate-700 hover:bg-slate-50 transition-all">
                                    Browse Services
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Side Notifications / Action -->
                    <div class="space-y-10">
                        <!-- Notification Card -->
                        <div class="bg-indigo-600 rounded-[3rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-indigo-600/20">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                            <h3 class="text-xl font-bold mb-4 relative z-10">Need Help?</h3>
                            <p class="text-indigo-100 text-sm leading-relaxed mb-8 relative z-10">
                                Our community experts are available to guide you through your legal or business processing in Italy.
                            </p>
                            <button class="w-full py-4 bg-white text-indigo-600 rounded-2xl font-bold shadow-xl hover:bg-indigo-50 transition-all relative z-10">
                                Contact Support
                            </button>
                        </div>

                        <!-- Tip of the day -->
                        <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Pro Tip</h4>
                            <p class="text-slate-700 font-medium leading-relaxed italic">
                                "Upload all your documents in high resolution to speed up the verification process by up to 40%."
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
