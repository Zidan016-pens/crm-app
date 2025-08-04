<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useCustomer } from '@/composables/useCustomer';
import { useInteraction } from '@/composables/useInteraction';
import { useUsers } from '@/composables/useUsers';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Category from '@/types/category';
import Customer from '@/types/customer';
import { Roles } from '@/types/user';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import Multiselect from 'vue-multiselect';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Create a new User',
        href: '/users/create',
    },
];
defineProps<{
    roles: Roles[]
}>();

const { form, resetForm, handleCreate, handleRoleChange, selectedRole } = useUsers();

onMounted(() => {
    resetForm();
});

</script>

<template>

    <Head title="Create a new Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div class="space-y-2">
                <Label for="customer">Roles</Label>
                <Multiselect :options="roles" v-model="selectedRole" label="name" placeholder="Select Role"
                    track-by="id" @update:modelValue="handleRoleChange(selectedRole)" />

                <div class="text-red-500">{{ form.errors.role_id }}</div>
            </div>

            <div class="space-y-2">
                <Label for="subject">Name</Label>
                <Input v-model="form.name" type="text" placeholder="Name" />
                <div class="text-red-500">{{ form.errors.name }}</div>
            </div>
            <div class="space-y-2">
                <Label for="subject">Email</Label>
                <Input v-model="form.email" type="email" placeholder="Email" />
                <div class="text-red-500">{{ form.errors.email }}</div>
            </div>
            <div class="space-y-2">
                <Label for="subject">Password</Label>
                <Input v-model="form.password" type="password" placeholder="Password" />
                <div class="text-red-500">{{ form.errors.password }}</div>
            </div>

            <div class="flex gap-4 mt-4">
                <Button @click="handleCreate" class="bg-green-600 text-white px-4 py-2 rounded">Save</Button>
                <Link href="/users"><Button class="bg-blue-600 text-white px-4 py-2 rounded">Back</Button></Link>
            </div>
        </div>
    </AppLayout>
</template>
