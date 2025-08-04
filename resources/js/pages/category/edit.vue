<script setup lang="ts">
import AuditTable from '@/components/AuditTable.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useCategory } from '@/composables/useCategory';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Category from '@/types/category';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';

const porps = defineProps<{
    category: Category
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit category',
        href: `/categories/${porps.category.id}/edit`,
    },
];
const {handleUpdate, form, setForm} = useCategory();

onMounted(() => {
    setForm(porps.category);
});

watch(() => porps.category, (newCategory) => {
    setForm(newCategory);
});
</script>

<template>

    <Head title="Edit category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div class="space-y-2">
                <Label for="name">Name</Label>
                <Input v-model="form.name" type="text" placeholder="Category Name" />
                <div class="text-red-500">{{ form.errors.name }}</div>
            </div>

            <div class="flex gap-4 mt-4">
                <Button @click="handleUpdate(porps.category.id)"
                        :disabled="form.processing"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Save
                </Button>
                <Link href="/categories"><Button class="bg-blue-600 text-white px-4 py-2 rounded">Back</Button></Link>
            </div>

            <AuditTable :audits="porps.category.audits", href="categories"/>
        </div>
    </AppLayout>
</template>
