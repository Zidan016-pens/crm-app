<script setup lang="ts">
import AuditTable from '@/components/AuditTable.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useInteraction } from '@/composables/useInteraction';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Category from '@/types/category';
import Customer from '@/types/customer';
import Interaction from '@/types/interaction';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, watch } from 'vue';
import Multiselect from 'vue-multiselect';

const props = defineProps<{
    interaction: Interaction;
    customers: Customer[]
    categories: Category[];
}>();
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Edit Interaction',
        href: `/interactions/${props.interaction.id}/edit`,
    },
];
const { form, setForm, handleUpdate, addNote, removeNote, handleFileUpload, selectedCategory, selectedCustomer, handleCustomerChange, handleCategoryChange } = useInteraction();

onMounted(() => {
    setForm(props.interaction);
    console.log(JSON.stringify(props.interaction, null, 2));
})

watch(() => props.interaction, (newInteraction) => {
    setForm(newInteraction);
});

</script>

<template>

    <Head title="Create a new Interaction" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-4 p-4">
            <div class="space-y-2">
                <Label for="customer">Customer</Label>
                <Multiselect :options="customers" v-model="selectedCustomer" label="name" placeholder="Select Customer"
                    track-by="id" @update:modelValue="handleCustomerChange(selectedCustomer)" />

                <div class="text-red-500">{{ form.errors.customer_id }}</div>
            </div>

            <div class="space-y-2">
                <Label for="category">Category</Label>
                <Multiselect :options="categories" v-model="selectedCategory" label="name" placeholder="Select Category"
                    track-by="id" @update:modelValue="handleCategoryChange(selectedCategory)" />
                <div class="text-red-500">{{ form.errors.category_id }}</div>
            </div>

            <div class="space-y-2">
                <Label for="subject">Subject</Label>
                <Input v-model="form.subject" type="text" placeholder="Interaction Subject" />
                <div class="text-red-500">{{ form.errors.subject }}</div>
            </div>

            <div class="space-y-2">
                <Label for="interaction_date">Date</Label>
                <Input v-model="form.interaction_date" type="datetime-local" />
                <div class="text-red-500">{{ form.errors.interaction_date }}</div>
            </div>

            <div class="space-y-2">
                <Label for="is_followup">Follow Up?</Label>
                <input type="checkbox" v-model="form.is_followup" />
            </div>

            <div class="space-y-2">
                <Label>Notes</Label>
                <div v-for="(note, index) in form.notes" :key="index" class="flex gap-2 items-center">
                    <Input v-model="form.notes[index]" type="text" placeholder="Note" />
                    <Button @click="removeNote(index)" class="bg-red-500 text-white px-2 py-1 rounded">Remove</Button>
                </div>
                <Button @click="addNote" class="bg-green-600 text-white px-3 py-1 rounded">Add Note</Button>
            </div>

            <div class="space-y-2">
                <Label for="pdf_file">Berkas Pendukung</Label>
                <Input type="file" accept="application/pdf" @change="handleFileUpload" />
                <div class="text-red-500">{{ form.errors.pdf_file }}</div>
            </div>

            <div v-if="form.pdf_path" class="space-y-2 gap-2">
                <a :href="`/storage/${form.pdf_path}`" class="text-blue-600 underline" target="_blank">Lihat File
                    PDF</a>
                <Button @click="form.pdf_path = null" class="bg-red-500 text-white px-2 py-1 rounded">Remove
                    PDF</Button>
            </div>

            <div class="flex gap-4 mt-4">
                <Button @click="handleUpdate(props.interaction.id)"
                    class="bg-green-600 text-white px-4 py-2 rounded">Save</Button>
                <Link href="/interactions"><Button class="bg-blue-600 text-white px-4 py-2 rounded">Back</Button></Link>
            </div>

            <AuditTable :audits="props.interaction.audits", href="interactions" />
        </div>
    </AppLayout>
</template>
