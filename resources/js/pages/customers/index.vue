<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { useCustomer } from '@/composables/useCustomer';
import Customer from '@/types/customer';
import { Paginated } from '@/types/paggination';
import Paggination from '@/components/Paggination.vue';
import { CustomerFilter } from '@/types/filter';
import { onMounted } from 'vue';
import { useFilter } from '@/composables/userFilter';

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Customers',
    href: '/customers',
  },
];

const props = defineProps<{
  customers: Paginated<Customer>;
}>();

const filter = useFilter({
  search: '',
  is_active: '',
  sort: 'created_at',
  direction: 'desc'
}, 'customers.index'
)
const {
  showModal,
  closeModal,
  openModal,
  selectedCustomer,
  goToEdit,
  showDelete,
  closeDeleteModal,
  openDeleteModal,
  handleDeleteCustomer
} = useCustomer();
</script>

<template>

  <Head title="Customers" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4 overflow-x-auto overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Customer List</h1>
        <Link href="/customers/create" as="button"
          class="bg-blue-600 text-white px-4 py-2 font-medium rounded hover:bg-blue-700 transition">
        Add New Customer
        </Link>
      </div>
      <div class="flex flex-wrap gap-2 mb-4">
        <input v-model="filter.filters.value.search" placeholder="Search Name/Email" class="border p-2 rounded" />
        <select v-model="filter.filters.value.is_active" class="border p-2 rounded">
          <option value="">All</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
        <select v-model="filter.filters.value.direction" class="border p-2 rounded">
          <option value="asc">newest</option>
          <option value="desc">oldest</option>
        </select>
      </div>
      <div class="min-w-full bg-white rounded shadow" style="overflow:auto; max-height:500px;">
        <table class="min-w-full">
          <thead>
            <tr>
              <th class="px-4 py-2 text-left">Name</th>
              <th class="px-4 py-2 text-left">Email</th>
              <th class="px-4 py-2 text-left">Phone</th>
              <th class="px-4 py-2 text-left">Status</th>
              <th class="px-4 py-2 text-left">Interaction</th>
              <th class="px-4 py-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="customer in props.customers.data" :key="customer.id">
              <td class="px-4 py-2">{{ customer.name }}</td>
              <td class="px-4 py-2">{{ customer.email }}</td>
              <td class="px-4 py-2">{{ customer.number }}</td>
              <td class="px-4 py-2" :class="customer.is_active ? 'text-green-600 font-semibold' : 'text-gray-500'">
                {{ customer.is_active ? 'Active' : 'Inactive' }}
              </td>
              <td class="px-4 py-2">
                <Link :href="`/customers/${customer.id}/interactions`" class="text-blue-600 hover:underline">
                {{ customer.interactions?.length || 0 }} Interaction
                </Link>
              </td>
              <td class="px-4 py-2">
                <Button @click.prevent="goToEdit(customer.id)"
                  class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition text-sm">
                  Edit
                </Button>

                <Button @click.prevent="openDeleteModal(customer)"
                  class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700 transition text-sm ml-2">
                  Delete
                </Button>

                <Button class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 transition text-sm ml-2"
                  @click="openModal(customer)">
                  Details
                </Button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <Paggination :elements="props.customers" />
    </div>
  </AppLayout>

  <div v-if="showModal" class="fixed inset-0 flex items-center justify-center z-50 bg-black/50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
      <h2 class="text-xl font-semibold mb-4">Customer Detail</h2>
      <p><strong>Name:</strong> {{ selectedCustomer?.name }}</p>
      <p><strong>Email:</strong> {{ selectedCustomer?.email }}</p>
      <p><strong>Phone:</strong> {{ selectedCustomer?.number }}</p>
      <p><strong>Address:</strong> {{ selectedCustomer?.address || '-' }}</p>
      <p><strong>Company:</strong> {{ selectedCustomer?.company || '-' }}</p>
      <div>
        <strong>Extra Info:</strong>
        <ul v-if="selectedCustomer?.extra_info?.length">
          <li v-for="(info, idx) in selectedCustomer.extra_info" :key="idx">- {{ info }}</li>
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

  <!-- Delete Confirmation Modal -->
  <div v-if="showDelete" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow p-6 max-w-sm w-full">
      <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
      <p>Apakah kamu yakin ingin menghapus <strong>{{ selectedCustomer?.name }}</strong>?</p>

      <div class="mt-6 flex justify-end space-x-2">
        <Button @click="closeDeleteModal"
          class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 text-black">Batal</Button>
        <Button @click="handleDeleteCustomer"
          class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</Button>
      </div>
    </div>
  </div>
</template>
