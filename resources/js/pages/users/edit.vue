<script setup lang="ts">
import AuditTable from '@/components/AuditTable.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useUsers } from '@/composables/useUsers';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Roles, Users } from '@/types/user';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';
import Multiselect from 'vue-multiselect';

const props = defineProps<{
    user: Users,
    roles: Roles[]
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit a User',
        href: `/users/${props.user.id}/edit`,
    },
];

const { form, setForm, handleUpdate, handleRoleChange, selectedRole } = useUsers();

onMounted(() => {
    setForm(props.user)
});

watch(() => props.user, (newUser) => {
    setForm(newUser);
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
                <Button @click="handleUpdate(props.user.id)" class="bg-green-600 text-white px-4 py-2 rounded">Save</Button>
                <Link href="/users"><Button class="bg-blue-600 text-white px-4 py-2 rounded">Back</Button></Link>
            </div>

            <AuditTable :audits="props.user.audits", href="users"/>
        </div>
    </AppLayout>
</template>
