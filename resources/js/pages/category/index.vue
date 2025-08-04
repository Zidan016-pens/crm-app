<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import Category from '@/types/category';
import { useCategory } from '@/composables/useCategory';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Category',
        href: '/categories',
    },
];
defineProps<{
    categories: Category[]
}>();

const { showDelete, openDeleteModal, closeDeleteModal, handleDelete, selectedCategory} = useCategory();

</script>

<template>
    <Head title="Categories" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">Category List</h1>
                <Link href="/categories/create" as="button"
                    class="bg-blue-600 text-white px-4 py-2 font-medium rounded hover:bg-blue-700 transition">
                Add New Category
                </Link>
            </div>
            <div class="min-w-full bg-white rounded shadow" style="overflow:auto; max-height:500px;">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">No</th>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(category, index) in categories" :key="category.id">
                            <td class="px-4 py-2">{{ index + 1 }}</td>
                            <td class="px-4 py-2">{{ category.name }}</td>
                            <td class="px-4 py-2">
                                <Link :href="`/categories/${category.id}/edit`"as="button">
                                    <Button
                                    class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition text-sm">Edit</Button>
                                </Link>
                                <Button @click.prevent="openDeleteModal(category)"
                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition text-sm ml-2">Delete</Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>

    <div v-if="showDelete" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow p-6 max-w-sm w-full">
      <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
      <p>Apakah kamu yakin ingin menghapus <strong>{{ selectedCategory?.name }}</strong>?</p>
    
      <div class="mt-6 flex justify-end space-x-2">
        <Button @click="closeDeleteModal" class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 text-black">Batal</Button>
        <Button @click="handleDelete(selectedCategory!.id)" class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</Button>
      </div>
    </div>
  </div>
</template>
