<script setup>
import Axios from "axios";
import {onMounted, reactive, ref} from 'vue';
import TodoAccordion from '@/components/TodoAccordion.vue'

const openIndex = ref(null)

const todos = reactive({
    todos: [],
    newTodo: {
        title: '',
        description: ''
    },
    add: false,
    update: false,
    isComplete: Boolean
})

const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index
}

async function getAllTodos(){
    await Axios.get("/todos").then((res) => {
        todos.todos = res.data.data
    }).catch((error) => {
        console.log(error)
    })
}

async function saveTodos() {
    //Update Todo
    if (todos.newTodo && todos.newTodo.id) {
        await Axios.put("/todos/" + todos.newTodo.id, todos.newTodo).then((res) => {
            todos.todos = res.data.data
            todos.newTodo = { title: '', description: '' }
            todos.add = false
            todos.update = false
        }).catch((error) => {
            console.log(error)
        })
        return
    }

    await Axios.post("/todos", todos.newTodo).then((res) => {
        todos.todos = res.data.data
        todos.newTodo = { title: '', description: '' };
        todos.add = false
        todos.update = false
    }).catch((error) => {
        console.log(error)
    })
}

function cancelEdit() {
    todos.newTodo = { title: '', description: '' }
    delete todos.newTodo.id
    todos.add = false
    todos.update = false
}

async function deleteTodo(id) {
    await Axios.delete("/todos/" + id).then((res) => {
        todos.todos = res.data.data
        todos.newTodo = { title: '', description: '' };
        todos.add = false
        todos.update = false
    }).catch((error) => {
        console.log(error)
    })
}



onMounted(() => {
    getAllTodos()
})

</script>
<template>
    <div class="h-full grid place-items-center">
        <div>
        <header class="h-14 mb-4 w-96 bg-heading">
            <h1 class="grid place-items-center h-full font-bold text-xl text-white">Todo List</h1>
        </header>
        <section class="bg-white w-96 shadow-lg">
            <div class="">
            <ul class="p-5">
                    <TodoAccordion
                        v-for="(todo, index) in todos.todos"
                        :key="todo.id"
                        :todo="todo"
                        :index="index"
                        :is-open="openIndex === index"
                        @toggle="() => toggle(index)"
                        @delete="deleteTodo"
                        @edit="(t) => { todos.newTodo = { id: t.id, title: t.title, description: t.description ?? t.descriptionription }; todos.add = true; todos.update = true; }"
                    />
                    <li v-if="todos.todos.length === 0"  class=" text-lg text-gray-500">
                        Nothings to show
                    </li>
                </ul>
            </div>
        </section>
        <footer class=" mt-3 w-96 grid place-items-center h-full">
            <div v-if="!todos.add" class="w-32 h-10 ">
                <button class=" text-white w-full bg-heading p-3 rounded-3xl font-bold flex justify-center" @click="todos.add = !todos.add">
                    <i>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-bold">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </i>
                    Add
                </button>
            </div>
            <div v-if="todos.add" class="w-full flex flex-col gap-2 flex-1">
                <div>
                    <label class="pl-1 pb-2 text-sm ">Title</label>
                    <input type="text" autofocus v-model="todos.newTodo.title" class="pl-5 w-full py-2 focus:outline-heading text-gray-500 bg-white" placeholder="Title here..">
                </div>
                <div>
                    <label class="pl-1 pb-2 text-sm">Description</label>
                    <textarea v-model="todos.newTodo.description" class="pl-5 w-full py-2 focus:outline-heading text-gray-500 bg-white" placeholder="Description.."></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button @click.prevent="saveTodos" class="bg-heading w-full h-10 text-white text-lg font-semibold pt-1">{{ todos.update ? 'Update' : 'Add' }}</button>
                    <button v-if="todos.update" @click.prevent="cancelEdit" class="bg-gray-300 w-24 h-10 text-gray-700 text-lg font-semibold rounded">Cancel</button>
                </div>
            </div>
        </footer>
        </div>
    </div>
</template>

