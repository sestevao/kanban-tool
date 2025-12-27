<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineProps({
    boards: Array,
});

const form = useForm({
    name: '',
});

const createBoard = () => {
    form.post(route('boards.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Boards" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Boards</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="createBoard" class="mb-6 flex gap-4">
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="New Board Name"
                            class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block w-full max-w-md"
                        />
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                            :disabled="form.processing"
                        >
                            Create Board
                        </button>
                    </form>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        <Link
                            v-for="board in boards"
                            :key="board.id"
                            :href="route('boards.show', board.id)"
                            class="block p-6 bg-gray-50 dark:bg-gray-700 rounded-lg shadow hover:bg-gray-100 dark:hover:bg-gray-600 transition"
                        >
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ board.name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Created {{ new Date(board.created_at).toLocaleDateString() }}</p>
                        </Link>
                    </div>
                    
                    <div v-if="boards.length === 0" class="text-center text-gray-500 dark:text-gray-400 py-10">
                        No boards found. Create one to get started!
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
