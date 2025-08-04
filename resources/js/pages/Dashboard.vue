<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];
defineProps({
    stats: Object,
})
</script>

<template>

    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto">

            <div class="space-y-6">
                <h1 class="text-2xl font-bold">Dashboard</h1>

                <div class="grid grid-cols-3 gap-4">
                    <div class="p-4 bg-white shadow rounded">
                        <h2 class="text-lg font-semibold">Total Customers</h2>
                        <p class="text-3xl">{{ stats?.total_customers }}</p>
                    </div>
                    <div class="p-4 bg-white shadow rounded">
                        <h2 class="text-lg font-semibold">Total Interactions</h2>
                        <p class="text-3xl">{{ stats?.total_interactions }}</p>
                    </div>
                    <div class="p-4 bg-white shadow rounded">
                        <h2 class="text-lg font-semibold">Total Follow-Ups</h2>
                        <p class="text-3xl">{{ stats?.total_followup }}</p>
                    </div>
                </div>

                <!-- Recent Customers -->
                <div class="mt-8">
                    <h2 class="text-xl font-semibold mb-2">Recent Customers</h2>
                    <ul class="bg-white rounded shadow divide-y">
                        <li v-for="cust in stats?.recent_customers" :key="cust.id" class="p-3">
                            {{ cust.name }} - {{ cust.email }}
                        </li>
                    </ul>
                </div>

                <!-- Recent Interactions -->
                <div class="mt-8">
                    <h2 class="text-xl font-semibold mb-2">Recent Interactions</h2>
                    <ul class="bg-white rounded shadow divide-y">
                        <li v-for="i in stats?.recent_interactions" :key="i.id" class="p-3">
                            {{ i.customer?.name }} - {{ i.notes }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
