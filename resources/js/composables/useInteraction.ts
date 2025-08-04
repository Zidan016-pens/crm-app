import Category from "@/types/category";
import Customer from "@/types/customer";
import Interaction from "@/types/interaction";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import { useToast } from "vue-toastification";

const toast = useToast();

const selectedInteraction = ref<Interaction | null>(null);
const selectedCustomer = ref<Customer | null>(null);
const selectedCategory = ref<Category | null>(null);
const form = useForm({
    interaction_date: '',
    subject: '',
    notes: [] as string[],
    customer_id: null as string | null,
    category_id: null as string | null,
    is_followup: false as boolean,
    pdf_file: null as File | null,
    pdf_path: null as string | null,
})

const setForm = (interaction: Interaction) => {
    selectedCategory.value = interaction.category ?? null;
    selectedCustomer.value = interaction.customer ?? null;
    form.interaction_date = interaction.interaction_date
        ? new Date(interaction.interaction_date).toISOString().slice(0, 16)
        : '';
    form.subject = interaction.subject;
    form.notes = interaction.notes ?? [];
    form.customer_id = interaction.customer_id ?? null;
    form.category_id = interaction.category_id ?? null;
    form.is_followup = interaction.is_followup;
    form.pdf_path = interaction.pdf_path ?? null;
    form.pdf_file = null;
}

const resetForm = () => {
    selectedCategory.value = null;
    selectedCustomer.value = null;
    form.interaction_date = '';
    form.subject = '';
    form.notes = [];
    form.customer_id = null;
    form.category_id = null;
    form.is_followup = false;
    form.pdf_path = null;
    form.pdf_file = null;
}

const handleCreate = () => {
    form.post('/interactions', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
            toast.success('Interaction created successfully!');
        },
        onError: () => {
            toast.error('Failed to create interaction. Please check the form.');
        }
    });
}

const handleUpdate = (id: string) => {

    console.log(form.data());
    form.submit('post', `/interactions/${id}?_method=PUT`, {
        forceFormData: true,
        onStart: () => {
            console.log('Submitting...');
        },
        onSuccess: () => {
            resetForm();
            toast.success('Interaction updated successfully!');
        },
        onError: () => {
            toast.error('Failed to update interaction. Please check the form.');
        },
    })

}

function handleFileUpload(event: Event) {
    const target = event.target as HTMLInputElement
    const file = target.files?.[0]
    if (file) {
        form.pdf_file = file
    }
}

const addNote = () => {
    form.notes.push('');
};

const removeNote = (index: number) => {
    form.notes.splice(index, 1);
};

const handleCustomerChange = (val: Customer | null) => {
    form.customer_id = val?.id || null;
};
const handleCategoryChange = (val: Category | null) => {
    form.category_id = val?.id || null;
};

const showModal = ref(false);
const openModal = (interaction: Interaction) => {
    selectedInteraction.value = interaction ?? null;
    showModal.value = true;
};
const closeModal = () => {
    showModal.value = false;
    selectedInteraction.value = null;
};

const showDelete = ref(false);
const openDeleteModal = (interaction: Interaction) => {
    selectedInteraction.value = interaction;
    showDelete.value = true;
};
const closeDeleteModal = () => {
    showDelete.value = false;
    selectedInteraction.value = null;
};

const handleDelete = (id: string) => {
    form.delete(`/interactions/${id}`, {
        onStart: () => {
            console.log('Deleting...');
        },
        onSuccess: () => {
            closeDeleteModal();
            toast.success('Interaction deleted successfully!');
        },
        onError: () => {
            toast.error('Failed to delete interaction.');
        },
    });
}

export function useInteraction() {
    return {
        form,
        setForm,
        resetForm,
        handleCreate,
        handleUpdate,
        addNote,
        handleFileUpload,
        removeNote,
        selectedCategory,
        selectedCustomer,
        handleCategoryChange,
        handleCustomerChange,
        showModal,
        openModal,
        closeModal,
        selectedInteraction,
        showDelete,
        openDeleteModal,
        closeDeleteModal,
        handleDelete
    }
};