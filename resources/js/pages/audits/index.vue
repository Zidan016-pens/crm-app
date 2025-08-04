<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Paginated } from '@/types/paggination';
import { useToast } from 'vue-toastification';
import { Audit } from '@/types/audit';
import { useFilter } from '@/composables/userFilter';
import Paggination from '@/components/Paggination.vue';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Audits Trail',
        href: '/audits',
    },
];

const toast = useToast()
const props = defineProps<{
    audits: Paginated<Audit>;
}>();

const selectedAudit = ref<Audit | null>(null);
const showModal = ref(false);

function openModal(audit: Audit) {
    selectedAudit.value = audit;
    showModal.value = true;
}

function closeModal() {
    selectedAudit.value = null;
    showModal.value = false;
}

function handleRestore(id: number) {
    router.post(
        route('audits.restore', {
            auditId: id,
            href: 'audits'
        }),
        {},
        {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
                toast.success("success restore data");
            },
            onError: () => {
                toast.error("fail restore data");
            }
        }
    )
}

const filter = useFilter({
    search : ''
}, 'audits.index')
</script>

<template>

    <Head title="Audits Trail" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto mr-2">
            <input v-model="filter.filters.value.search" placeholder="Search "
                        class="border p-2 rounded" />
            <div v-if="audits.data.length > 0" class="mt-2 border-t pt-4">
                <h3 class="text-lg font-semibold mb-2">Riwayat Perubahan</h3>
                <div v-for="audit in props.audits.data" :key="audit.id" class="border p-3 rounded mb-3 bg-gray-50">
                    <div class="text-sm text-gray-600">
                        <span class="font-semibold">{{ audit.event.toUpperCase() }}</span> oleh
                        <span class="text-blue-700 font-medium">
                            {{ audit.user?.name || 'Unknown' }}
                        </span>
                        pada
                        {{ new Date(audit.created_at).toLocaleString() }}
                    </div>
                    <div class="mt-2 text-sm">
                        <strong>Perubahan:</strong>
                        <div v-if="Object.keys(audit.old_values).length > 0" class="grid gap-1 mt-1 max-w-full sm:max-w-[600px] w-full">
                            <div v-for="(oldValue, key) in audit.old_values" :key="key"
                                class="bg-white border p-2 rounded">
                                <span class="font-semibold">{{ key }}:</span>
                                <span class="text-red-600 line-through mr-2">{{ oldValue }}</span>
                                <span class="text-green-600">{{ audit.new_values[key] }}</span>
                            </div>
                        </div>
                        <div v-else class="text-gray-500">Tidak ada perubahan yang tercatat.</div>
                    </div>
                    <div class="mt-2">
                        <button class="text-sm text-blue-700 underline" @click="openModal(audit)">
                            Lihat Detail & Restore
                        </button>
                    </div>
                </div>
            </div>
            <Paggination :elements="props.audits"/>
        </div>
    </AppLayout>
    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
        <div class="bg-white rounded-lg shadow-lg max-w-xl w-full p-6">
            <h4 class="text-lg font-bold mb-2">Detail Perubahan</h4>
            <div v-if="selectedAudit" class="text-sm space-y-2">
                <p><strong>Event:</strong> {{ selectedAudit.event }}</p>
                <p><strong>User:</strong> {{ selectedAudit.user?.name || 'Unknown' }}</p>
                <p><strong>Waktu:</strong> {{ new Date(selectedAudit.created_at).toLocaleString() }}</p>
                <div>
                    <strong>Old Values:</strong>
                    <ul class="list-disc ml-5">
                        <li v-for="(val, key) in selectedAudit.old_values" :key="key">
                            <strong>{{ key }}:</strong> {{ val }}
                        </li>
                    </ul>
                </div>
                <div>
                    <strong>New Values:</strong>
                    <ul class="list-disc ml-5">
                        <li v-for="(val, key) in selectedAudit.new_values" :key="key">
                            <strong>{{ key }}:</strong> {{ val }}
                        </li>
                    </ul>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-4">
                <button @click="closeModal"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded">
                    Batal
                </button>
                <button @click="handleRestore(selectedAudit!.id)"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">
                    Restore Data
                </button>
            </div>
        </div>
    </div>
</template>
