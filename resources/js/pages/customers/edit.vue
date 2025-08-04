<script setup lang="ts">
import AuditTable from '@/components/AuditTable.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useCustomer } from '@/composables/useCustomer';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Customer from '@/types/customer';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';

const props = defineProps<{ customer: Customer }>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit a Customer',
        href: `/customers/${props.customer.id}/edit`,
    }
];
const { form, handleUpdateCustomer, removeExtraInfo, addExtraInfo, setFormFromCustomer} = useCustomer();

onMounted(()=>{
    setFormFromCustomer(props.customer);
})
watch(() => props.customer, (newCustomer) => {
  setFormFromCustomer(newCustomer);
});
</script>

<template>
    <Head title="Edit Customer" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-2 rounded-xl p-4 overflow-x-auto overflow-y-auto">
            <div class="space-y-4">
                <Label for="name">Name</Label>
                <Input v-model="form.name" type="text" placeholder="Name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                <div class="text-red-500">{{ form.errors.name }}</div>
            </div>
            <div class="space-y-4">
                <Label for="number">Phone</Label>
                <Input v-model="form.number" type="number" placeholder="Phone Number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                <div class="text-red-500">{{ form.errors.number }}</div>
            </div>
            <div class="space-y-4">
                <Label for="email">Email</Label>
                <Input v-model="form.email" type="text" id="email" placeholder="Email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                <div class="text-red-500">{{ form.errors.email }}</div>
            </div>
            <div class="space-y-4">
                <Label for="address">Address</Label>
                <Input v-model="form.address" type="text" id="address" placeholder="Address" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                <div class="text-red-500">{{ form.errors.address }}</div>
            </div>
            <div class="space-y-4">
                <Label for="company">Company</Label>
                <Input v-model="form.company" type="text" id="company" placeholder="Company" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                <div class="text-red-500">{{ form.errors.company }}</div>
            </div>

            <div class="space-y-4">
                <Label for="extra_info">Extra Info</Label>
                <div v-for="(info, index) in form.extra_info" :key="index" class="flex items-center space-x-2">
                    <Input v-model="form.extra_info[index]" type="text" placeholder="Extra Info" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50" />
                    <Button @click="removeExtraInfo(index)" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition">Remove</Button>
                </div>
                <Button @click="addExtraInfo" class="bg-green-600 text-white px-4 py-2 font-medium rounded hover:bg-green-700 transition">Add Extra Info</Button>
            </div>

            <div class="space-y-4">
                <Label for="is_active">Active</Label>
                <input v-model="form.is_active" type="checkbox" id="is_active" class="mt-1" />
            </div>

            <div class="flex gap-2 items-center mb-4">
            <Button @click="handleUpdateCustomer(customer.id)" class="bg-green-600 text-white px-4 py-2 font-medium rounded hover:bg-green-700 transition">
                Save
            </Button>
            <Link href="/customers"> <Button class="bg-blue-600 text-white px-4 py-2 font-medium rounded hover:bg-blue-700 transition">
                Back
            </Button></Link>
            </div>

            <AuditTable :audits="props.customer.audits", href="customers"/>
        </div>
    </AppLayout>
</template>
