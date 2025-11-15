<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import auth from '../services/auth'

auth.init()

const router = useRouter()
const form = reactive({ email: '', password: '' })
const error = ref('')

async function submit() {
    error.value = ''
    try {
        await auth.login(form)
        router.push({ name: 'home' })
    } catch (e) {
        error.value = e.response?.data?.message || 'Login failed'
    }
}
</script>

<template>
    <div class="max-w-md mx-auto mt-12">
        <h1 class="text-2xl font-bold mb-4">Login</h1>
        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-sm">Email</label>
                <input v-model="form.email" type="email" required class="w-full border rounded px-3 py-2" />
            </div>
            <div>
                <label class="block text-sm">Password</label>
                <input v-model="form.password" type="password" required class="w-full border rounded px-3 py-2" />
            </div>
            <div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Login</button>
            </div>
            <p class="text-sm">Don't have an account? <router-link to="/register" class="text-blue-600">Register</router-link></p>
        </form>
        <p v-if="error" class="text-red-600 mt-4">{{ error }}</p>
    </div>
</template>

