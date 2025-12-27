<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import draggable from 'vuedraggable';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    board: Object,
});

const columns = ref([...props.board.columns]);

watch(() => props.board, (newBoard) => {
    columns.value = [...newBoard.columns];
}, { deep: true });

const columnForm = useForm({
    name: '',
});

const taskForms = ref({});

const createColumn = () => {
    columnForm.post(route('columns.store', props.board.id), {
        onSuccess: () => columnForm.reset(),
    });
};

const getTaskForm = (columnId) => {
    if (!taskForms.value[columnId]) {
        taskForms.value[columnId] = useForm({
            content: '',
        });
    }
    return taskForms.value[columnId];
};

const createTask = (columnId) => {
    const form = getTaskForm(columnId);
    form.post(route('tasks.store', columnId), {
        onSuccess: () => form.reset(),
    });
};

const deleteTask = (taskId) => {
    if (confirm('Are you sure?')) {
        router.delete(route('tasks.destroy', taskId));
    }
};

const deleteColumn = (columnId) => {
    if (confirm('Are you sure? This will delete all tasks in this column.')) {
        router.delete(route('columns.destroy', columnId));
    }
};

const onTaskChange = (event, columnId) => {
    if (event.added) {
        const task = event.added.element;
        const newIndex = event.added.newIndex;
        
        router.put(route('tasks.move', task.id), {
            column_id: columnId,
            position: newIndex
        }, {
            preserveScroll: true,
        });
    } else if (event.moved) {
        const task = event.moved.element;
        const newIndex = event.moved.newIndex;
        
        router.put(route('tasks.move', task.id), {
            column_id: columnId,
            position: newIndex
        }, {
            preserveScroll: true,
        });
    }
};

// Edit Modal Logic
const editingTask = ref(null);
const editTaskForm = useForm({
    id: null,
    content: '',
    description: '',
    priority: 'medium',
    due_date: '',
});

const openEditModal = (task) => {
    editingTask.value = task;
    editTaskForm.id = task.id;
    editTaskForm.content = task.content;
    editTaskForm.description = task.description || '';
    editTaskForm.priority = task.priority || 'medium';
    editTaskForm.due_date = task.due_date || '';
};

const closeEditModal = () => {
    editingTask.value = null;
    editTaskForm.reset();
};

const updateTask = () => {
    editTaskForm.put(route('tasks.update', editTaskForm.id), {
        onSuccess: () => closeEditModal(),
    });
};

const getPriorityColor = (priority) => {
    switch (priority) {
        case 'high': return 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200';
        case 'medium': return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200';
        case 'low': return 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200';
        default: return 'bg-gray-100 text-gray-800';
    }
};
</script>

<template>
    <Head :title="board.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ board.name }}</h2>
                <form @submit.prevent="createColumn" class="flex gap-2">
                    <input
                        v-model="columnForm.name"
                        type="text"
                        placeholder="New Column"
                        class="text-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"
                    />
                    <button
                        type="submit"
                        class="px-3 py-1 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-500"
                        :disabled="columnForm.processing"
                    >
                        Add Column
                    </button>
                </form>
            </div>
        </template>

        <div class="py-12 overflow-x-auto h-full">
            <div class="max-w-full mx-auto sm:px-6 lg:px-8 h-full">
                <div class="flex gap-6 h-full items-start">
                    
                    <div
                        v-for="column in columns"
                        :key="column.id"
                        class="w-80 bg-gray-100 dark:bg-gray-800 rounded-lg p-4 flex-shrink-0 shadow max-h-screen overflow-y-auto"
                    >
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-700 dark:text-gray-300">{{ column.name }}</h3>
                            <button @click="deleteColumn(column.id)" class="text-red-500 hover:text-red-700 text-xs">
                                Delete
                            </button>
                        </div>

                        <draggable
                            v-model="column.tasks"
                            group="tasks"
                            item-key="id"
                            class="flex flex-col gap-3 min-h-[50px]"
                            @change="onTaskChange($event, column.id)"
                        >
                            <template #item="{ element }">
                                <div 
                                    class="bg-white dark:bg-gray-700 p-3 rounded shadow cursor-pointer group relative hover:ring-2 hover:ring-indigo-500"
                                    @click="openEditModal(element)"
                                >
                                    <div class="flex justify-between items-start mb-2">
                                        <p class="text-gray-800 dark:text-gray-200 font-medium">{{ element.content }}</p>
                                        <button 
                                            @click.stop="deleteTask(element.id)" 
                                            class="text-red-400 opacity-0 group-hover:opacity-100 transition hover:text-red-600"
                                        >
                                            &times;
                                        </button>
                                    </div>
                                    
                                    <div class="flex gap-2 text-xs">
                                        <span 
                                            v-if="element.priority" 
                                            class="px-2 py-0.5 rounded-full"
                                            :class="getPriorityColor(element.priority)"
                                        >
                                            {{ element.priority }}
                                        </span>
                                        <span 
                                            v-if="element.due_date" 
                                            class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200"
                                        >
                                            {{ new Date(element.due_date).toLocaleDateString() }}
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </draggable>

                        <div class="mt-4">
                            <form @submit.prevent="createTask(column.id)">
                                <textarea
                                    v-model="getTaskForm(column.id).content"
                                    placeholder="Add a task..."
                                    class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm p-2"
                                    rows="2"
                                    @keydown.enter.prevent="createTask(column.id)"
                                ></textarea>
                                <button
                                    type="submit"
                                    class="mt-2 w-full py-1 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-500"
                                >
                                    Add Task
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Edit Task Modal -->
        <Modal :show="!!editingTask" @close="closeEditModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Edit Task
                </h2>

                <div class="mt-6">
                    <InputLabel for="content" value="Content" />
                    <TextInput
                        id="content"
                        v-model="editTaskForm.content"
                        type="text"
                        class="mt-1 block w-full"
                        ref="contentInput"
                        placeholder="Task content"
                    />
                    <InputError :message="editTaskForm.errors.content" class="mt-2" />
                </div>

                <div class="mt-4">
                    <InputLabel for="description" value="Description" />
                    <textarea
                        id="description"
                        v-model="editTaskForm.description"
                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        rows="3"
                        placeholder="Add a description..."
                    ></textarea>
                    <InputError :message="editTaskForm.errors.description" class="mt-2" />
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <div>
                        <InputLabel for="priority" value="Priority" />
                        <select
                            id="priority"
                            v-model="editTaskForm.priority"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        >
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                        <InputError :message="editTaskForm.errors.priority" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="due_date" value="Due Date" />
                        <TextInput
                            id="due_date"
                            v-model="editTaskForm.due_date"
                            type="date"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="editTaskForm.errors.due_date" class="mt-2" />
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeEditModal">
                        Cancel
                    </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        :class="{ 'opacity-25': editTaskForm.processing }"
                        :disabled="editTaskForm.processing"
                        @click="updateTask"
                    >
                        Save Changes
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
