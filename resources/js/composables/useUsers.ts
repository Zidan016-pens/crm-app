import { Roles, Users } from "@/types/user";
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import { useToast } from "vue-toastification";
import { useFilter } from "./userFilter";

const toast = useToast();
const selectedUser = ref<Users | null>(null);
const selectedRole = ref<Roles | null>(null);
const form = useForm({
    name: '',
    email: '',
    password: '',
    role_id: null as number | null,
});

const setForm = (user: Users) => {
    selectedRole.value = user.role ?? null;
    form.name = user.name || '';
    form.email = user.email || '';
    form.role_id = user.role_id || 0;
    form.password = user.password || '';
}

const resetForm = () => {
    selectedRole.value = null;
    form.reset();
}

const handleCreate = () => {
    form.post('/users', {
        onSuccess: () => {
            resetForm();
            toast.success('User created successfully.');
        },
        onError: () => {
            toast.error('Failed to create user.');
        },
    });
}

const handleUpdate = (id: number) => {
    form.submit('post', `/users/${id.toString()}?_method=PUT`, {
        onSuccess: () => {
            resetForm();
            toast.success('User updated successfully.');
        },
        onError: () => {
            toast.error('Failed to update user.');
        },
    });
}

const handleRoleChange = (role: Roles | null) => {
    form.role_id = role?.id || null;
}

const showDelete = ref(false);
const openDeleteModal = (user: Users) => {
    showDelete.value = true;
    selectedUser.value = user;
}
const closeDeleteModal = () => {
    showDelete.value = false;
    selectedUser.value = null;
}

const handleDelete = (id: number) => {
    form.delete(`users/${id}`, {
        onSuccess: () => {
            closeDeleteModal();
            toast.success('User deleted successfully.');
        },
        onError: () => {
            toast.error('Failed to delete user.');
        },
    });
}

const filter = useFilter({
    search: '',
    direction: 'desc',
    sort: 'created_at'
},'users.index')

export function useUsers() {
    return {
        form,
        setForm,
        resetForm,
        handleCreate,
        handleUpdate,
        showDelete,
        openDeleteModal,
        closeDeleteModal,
        handleDelete,
        selectedUser,
        selectedRole,
        handleRoleChange,
        filter,
    };
}
