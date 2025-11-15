<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import auth from '../services/auth'

const router = useRouter()
const isAuth = computed(() => !!auth.isAuthenticated.value)
const userName = computed(() => (auth.user.value && auth.user.value.name) || '')

async function logout() {
    await auth.logout()
    router.push({ name: 'login' })
}
</script>

<template>
    <nav class="bg-gray-100 border-b">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <router-link to="/" class="font-semibold text-lg">Todos</router-link>
        <div class="flex items-center space-x-4">
            <template v-if="isAuth">
                <span class="text-sm text-gray-700">Hello, {{ userName }}</span>
                <button @click="logout" class="text-sm bg-red-600 text-white px-3 py-1 rounded">Logout</button>
            </template>
            <template v-else>
                <router-link to="/login" class="text-sm text-blue-600">Login</router-link>
                <router-link to="/register" class="text-sm text-green-600">Register</router-link>
            </template>
        </div>
        </div>
    </nav>
</template>
