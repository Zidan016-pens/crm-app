<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Users } from '@/types/user';
import { useUsers } from '@/composables/useUsers';
import Paggination from '@/components/Paggination.vue';
import { onMounted } from 'vue';
import { Paginated } from '@/types/paggination';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Users',
        href: '/users',
    },
];
const props =defineProps<{
    users: Paginated<Users>
}>()

onMounted(()=>{
    console.log(props.users)
})
const { showDelete, openDeleteModal, closeDeleteModal, selectedUser, handleDelete, filter } = useUsers()
</script>

<template>

    <Head title="Users" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">User List</h1>
                <Link href="/users/create" as="button"
                    class="bg-blue-600 text-white px-4 py-2 font-medium rounded hover:bg-blue-700 transition">
                Add New User
                </Link>
            </div>
            <div class="flex flex-wrap gap-2 mb-4">
                    <input v-model="filter.filters.value.search" placeholder="Search Name/Email"
                        class="border p-2 rounded" />
                </div>
            <div class="min-w-full bg-white rounded shadow" style="overflow:auto; max-height:500px;">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Role</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users.data" :key="user.id">
                            <td class="px-4 py-2">{{ user.name }}</td>
                            <td class="px-4 py-2">{{ user.email }}</td>
                            <td class="px-4 py-2">{{ user.role.name }}</td>
                            <td class="px-4 py-2">
                                <Link :href="`/users/${user.id}/edit`" as="button">
                                <Button
                                    class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition text-sm">Edit</Button>
                                </Link>

                                <Button @click.prevent="openDeleteModal(user)"
                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition text-sm ml-2">Delete</Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Paggination :elements="users" />
        </div>
    </AppLayout>

    <div v-if="showDelete" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow p-6 max-w-sm w-full">
            <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
            <p>Apakah kamu yakin ingin menghapus <strong>{{ selectedUser?.name }}</strong>?</p>

            <div class="mt-6 flex justify-end space-x-2">
                <Button @click="closeDeleteModal"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 text-black">Batal</Button>
                <Button @click="handleDelete(selectedUser!.id)"
                    class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</Button>
            </div>
        </div>
    </div>
</template>
