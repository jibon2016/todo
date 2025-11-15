<script setup>
import {  defineEmits } from 'vue'

const props = defineProps({
    todo: { type: Object, required: true },
    index: { type: Number, required: true },
    isOpen: { type: Boolean, default: false },
})


const emit = defineEmits(['toggle', 'delete', 'update', 'show', 'edit'])

function onToggle() {
    emit('toggle')
}

function onDelete() {
    emit('delete', props.todo.id)
}


function emitEdit() {    
    emit('edit', props.todo)
}


</script>
<template>
    <li class="mb-3 bg-indigo-50 w-full ">
        <div @click="onToggle" class="w-full flex items-start justify-between p-4 bg-white rounded shadow-sm hover:shadow-md cursor-pointer">
            <div class="flex items-center space-x-3">
                <input
                type="checkbox"
                :checked="todo.is_complete"
                @click.stop="toggleComplete"
                class="w-5 h-5 text-indigo-600 border-gray-300 rounded"
                />
                <div>
                    <div class="text-gray-800 font-medium">{{ index + 1 }}. {{ todo.title }}</div>
                    
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <button @click.prevent="onDelete" class="text-sm text-red-500">Delete</button>
                <svg :class="['w-5 h-5 transform transition-transform', isOpen ? 'rotate-180' : 'rotate-0']" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>
        <div v-show="isOpen" class="mt-2 p-4 bg-gray-50 rounded-b border-t">
            <p class="text-gray-700 mb-3">{{ todo.desc || todo.description || 'No description' }}</p>
            <div class="flex items-center justify-end space-x-2">
                <button @click.prevent="emitEdit" class="text-sm bg-yellow-400 px-3 py-1 rounded">Edit</button>
                <button @click.prevent="onDelete" class="text-sm bg-red-500 text-white px-3 py-1 rounded">Delete</button>
            </div>
        </div>
    </li>
</template>
