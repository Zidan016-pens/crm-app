import Category from "@/types/category";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import { useToast } from "vue-toastification";

const toast = useToast();
const form = useForm({
  name: "",
});

const selectedCategory = ref<Category | null>(null);

const setForm = (category: Category)=>{
    form.name = category.name;
}

const resetForm = ()=>{
    form.name = "";
}

const handleCreate = ()=>{
    form.post("/categories", {
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
            toast.success("Category created successfully!");
        },
        onError:()=>{
            toast.error("Failed to create category. Please check form.");
        }
    });
}

const handleUpdate = (id: string)=>{
    form.submit("post", `/categories/${id}?_method=PUT`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
            toast.success("Category updated successfully!");
        },
        onError:()=>{
            toast.error("Failed to update category. Please check form.");
        }
    });
}

const showDelete = ref(false);

const openDeleteModal = (category: Category) => {
    selectedCategory.value = category;
    showDelete.value = true;
};

const closeDeleteModal = () => {
    selectedCategory.value = null;
    showDelete.value = false;
};

const handleDelete = (id: string) => {
    form.delete(`/categories/${id}`, {
        preserveScroll: true,
        onSuccess: () => {
            resetForm();
            closeDeleteModal();
            toast.success("Category deleted successfully!");
        },
        onError: () => {
            toast.error("Failed to delete category.");
        }
    });
};

export function useCategory() {
  return {
    form,
    showDelete,
    setForm,
    resetForm,
    handleCreate,
    handleUpdate,
    handleDelete,
    openDeleteModal,
    closeDeleteModal,
    selectedCategory
  };
}