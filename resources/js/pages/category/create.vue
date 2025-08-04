<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useCategory } from '@/composables/useCategory';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Create a new category',
        href: `/categories/create`,
    },
];
const {handleCreate, form, resetForm} = useCategory();

onMounted(() => {
    resetForm();
});

</script>

<template>

    <Head title="Create a new category" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div class="space-y-2">
                <Label for="name">Name</Label>
                <Input v-model="form.name" type="text" placeholder="Category Name" />
                <div class="text-red-500">{{ form.errors.name }}</div>
            </div>

            <div class="flex gap-4 mt-4">
                <Button @click="handleCreate"
                        :disabled="form.processing"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                    Save
                </Button>
                <Link href="/interactions"><Button class="bg-blue-600 text-white px-4 py-2 rounded">Back</Button></Link>
            </div>
        </div>
    </AppLayout>
</template>
