<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import Interaction from '@/types/interaction';
import { useInteraction } from '@/composables/useInteraction';
import { Paginated } from '@/types/paggination';
import Paggination from '@/components/Paggination.vue';
import { useFilter } from '@/composables/userFilter';
import Category from '@/types/category';
import Multiselect from 'vue-multiselect';
import { ref } from 'vue';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Interactions',
        href: '/interactions',
    },
];
const props = defineProps<{
    interactions: Paginated<Interaction>
    categories: Category[]
}>()



const filter = useFilter({
    search: '',
    category_name: '',
    is_followup: '',
    interaction_date_between: ['', ''],
    direction: 'desc',
    sort: 'created_at'
}, 'interactions.index')

const filterCategory = ref<Category | null>(null);
const handleCategoryFilter = (category: Category | null) => {
    filter.filters.value.category_name = category?.name ?? ""
}
const { showModal, selectedInteraction, openModal, closeModal, showDelete, openDeleteModal, closeDeleteModal, handleDelete } = useInteraction();
</script>

<template>

    <Head title="Interactions" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h1 class="text-2xl font-bold">Interaction List</h1>
                <Link href="/interactions/create" as="button"
                    class="bg-blue-600 text-white px-4 py-2 font-medium rounded hover:bg-blue-700 transition">
                Add New Interaction
                </Link>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Search input -->
                <input v-model="filter.filters.value.search" placeholder="Search Name/Email"
                    class="border p-2 rounded w-48" />

                <!-- Select Followup -->
                <select v-model="filter.filters.value.is_followup" class="border p-2 rounded w-36">
                    <option value="">All</option>
                    <option value="1">Follow Up</option>
                    <option value="0">Not Follow Up</option>
                </select>

                <div class="w-52" >
                    <Multiselect :options="categories" label="name" track-by="name" v-model="filterCategory"
                    @update:modelValue="handleCategoryFilter(filterCategory)"/>
                </div>

                <input type="date" v-model="filter.filters.value.interaction_date_between[0]"
                    class="border p-2 rounded w-44" />

                <input type="date" v-model="filter.filters.value.interaction_date_between[1]"
                    class="border p-2 rounded w-44" />

                <select v-model="filter.filters.value.direction" class="border p-2 rounded w-36">
                    <option value="asc">newest</option>
                    <option value="desc">oldest</option>
                </select>
            </div>

            <div class="min-w-full bg-white rounded shadow" style="overflow:auto; max-height:500px;">
                <table class="min-w-full">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">Subject</th>
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Customer</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="interaction in props.interactions.data" :key="interaction.id">
                            <td class="px-4 py-2">{{ interaction.subject }}</td>
                            <td class="px-4 py-2">
                                {{
                                    interaction.interaction_date
                                        ? new Date(interaction.interaction_date).toLocaleString('id-ID', {
                                            day: '2-digit',
                                            month: 'long',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            timeZone: 'Asia/Jakarta',
                                        })

                                        : '-'
                                }}
                            </td>
                            <td class="px-4 py-2"
                                :class="interaction.is_followup ? 'text-green-600 font-semibold' : 'text-gray-500'">
                                {{ interaction.is_followup ? 'Follow Up' : 'Not Follow Up' }}
                            </td>
                            <td class="px-4 py-2">{{ interaction.customer?.name }}</td>
                            <td class="px-4 py-2">
                                <Link :href="`/interactions/${interaction.id}/edit`"><Button as="button"
                                    class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition text-sm">Edit</Button>
                                </Link>
                                <Button @click="openDeleteModal(interaction)"
                                    class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition text-sm ml-2">Delete</Button>
                                <Button @click="openModal(interaction)"
                                    class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 transition text-sm ml-2">
                                    Details
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <Paggination :elements="props.interactions" />
        </div>
    </AppLayout>
    <div v-if="showModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black/50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h2 class="text-xl font-semibold mb-4">Interaction Detail</h2>
            <p><strong>Subjek:</strong> {{ selectedInteraction?.subject }}</p>
            <p><strong>Customer:</strong> {{ selectedInteraction?.customer?.name }}</p>
            <p><strong>Status:</strong> {{ selectedInteraction?.is_followup ? 'Follow Up' : 'Not Follow Up' }}</p>
            <p>
                <strong>Interaction Date:</strong>
                {{
                    selectedInteraction?.interaction_date
                        ? new Date(selectedInteraction.interaction_date).toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric',
                            timeZone: 'UTC',
                        })
                        : '-'
                }}
            </p>
            <p>
                <strong>PDF:</strong>
                <span v-if="selectedInteraction?.pdf_path">
                    <a :href="`/storage/${selectedInteraction.pdf_path}`" target="_blank"
                        class="text-blue-600 underline">
                        Lihat PDF
                    </a>
                </span>
                <span v-else>-</span>
            </p>
            <p><strong>Category:</strong> {{ selectedInteraction?.category?.name || '-' }}</p>
            <div>
                <strong>Notes:</strong>
                <ul v-if="selectedInteraction?.notes && selectedInteraction.notes.length">
                    <li v-for="(info, idx) in selectedInteraction.notes" :key="idx">- {{ info }}</li>
                </ul>
                <span v-else>-</span>
            </div>
            <div class="mt-6 flex justify-end">
                <Button @click="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Close
                </Button>
            </div>
        </div>
    </div>

    <div v-if="showDelete" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow p-6 max-w-sm w-full">
            <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
            <p>Apakah kamu yakin ingin menghapus <strong>{{ selectedInteraction?.subject }}</strong>?</p>

            <div class="mt-6 flex justify-end space-x-2">
                <Button @click="closeDeleteModal"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 text-black">Batal</Button>
                <Button @click="handleDelete(selectedInteraction!.id)"
                    class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</Button>
            </div>
        </div>
    </div>
</template>
