import { ref } from 'vue'
import { useForm, router } from '@inertiajs/vue3'
import type Customer from '@/types/customer'
import { useToast } from 'vue-toastification'

const selectedCustomer = ref<Customer | null>(null)
const toast = useToast()
const form = useForm({
  name: '',
  number: '',
  email: '',
  address: '',
  company: '',
  extra_info: [] as string[],
  is_active: true as boolean,
})

function goToEdit(id: string) {
  console.log(id)
  router.visit(`/customers/${id}/edit`)
}

function resetForm() {
  form.name = ''
  form.number = ''
  form.email = ''
  form.address = ''
  form.company = ''
  form.extra_info = []
  form.is_active = true
}

const addExtraInfo = () => {
    form.extra_info.push('');
  };

  const removeExtraInfo = (index: number) => {
    form.extra_info.splice(index, 1);
  };

function setFormFromCustomer(customer: Customer) {
  form.name = customer.name
  form.number = customer.number
  form.email = customer.email
  form.address = customer.address ?? ''
  form.company = customer.company ?? ''
  form.extra_info = customer.extra_info ?? []
  form.is_active = customer.is_active
}

function handleCreateCustomer() {
  form.number = String(form.number ?? '');
  form.post('/customers', {
    preserveScroll: true,
    onSuccess: () => {
      resetForm()
      toast.success('Customer berhasil dibuat!')
    }
  });
}

function handleUpdateCustomer(id: string) {
  form.number = String(form.number ?? '');
  form.put(`/customers/${id}`, {
    preserveScroll: true,
    onSuccess: () => {
      resetForm()
      toast.success('Customer berhasil diedit!')
    },
  })
}

const showModal = ref(false)
const openModal = (customer: Customer) => {
  selectedCustomer.value = customer
  showModal.value = true
}
const closeModal = () => {
  selectedCustomer.value = null
  showModal.value = false
}

const showDelete = ref(false)
const openDeleteModal = (customer: Customer) => {
  selectedCustomer.value = customer
  showDelete.value = true
}
const closeDeleteModal = () => {
  selectedCustomer.value = null
  showDelete.value = false
}

const handleDeleteCustomer = () => {
  if (!selectedCustomer.value) return
  router.delete(`/customers/${selectedCustomer.value.id}`, {
    preserveScroll: true,
    onSuccess: () => {
      closeDeleteModal()
      toast.success('Customer berhasil dihapus!')
    },
  })
}

export function useCustomer() {
  return {
    form,
    resetForm,
    setFormFromCustomer,
    handleCreateCustomer,
    addExtraInfo,
    showModal,
    closeModal,
    openModal,
    selectedCustomer,
    removeExtraInfo,
    handleUpdateCustomer,
    goToEdit,
    openDeleteModal,
    closeDeleteModal,
    showDelete,
    handleDeleteCustomer
  }
}
