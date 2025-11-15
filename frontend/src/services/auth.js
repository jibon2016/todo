import axios from 'axios'
import { ref } from 'vue'

axios.defaults.baseURL = import.meta.env.VITE_APP_URL;

const TOKEN_KEY = 'auth_token'

const isAuthenticated = ref(false)
const user = ref(null)

function setAxiosToken(token) {
if (token) {
	axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
} else {
	delete axios.defaults.headers.common['Authorization']
}
}

async function fetchUser() {
try {
	const res = await axios.get('/user')
	user.value = res.data?.data?.user
} catch (e) {
	user.value = null
	throw e
}
}

export default {
	isAuthenticated,
	user,

async login({ email, password }) {
	const response = await axios.post('/login', { email, password })
	const token = response.data?.data?.token
	if (token) {
		localStorage.setItem(TOKEN_KEY, token)
		setAxiosToken(token)
		isAuthenticated.value = true
		try {
			if (response.data?.data?.user) {
			user.value = response.data.data.user
			} else {
			await fetchUser()
			}
		} catch (e) {}
	}
	return response.data
},

async register({ name, email, password, confirm_password }) {
	const response = await axios.post('/registration', { name, email, password, confirm_password })
	const token = response.data?.data?.token
	if (token) {
	localStorage.setItem(TOKEN_KEY, token)
	setAxiosToken(token)
	isAuthenticated.value = true
	try {
		if (response.data?.data?.user) {
			user.value = response.data.data.user
		} else {
			await fetchUser()
		}
	} catch (e) {}
	}
	return response.data
},

async logout() {
	try {
		await axios.post('/logout')
	} catch (e) {
		console.error(e);
	}
	localStorage.removeItem(TOKEN_KEY)
	setAxiosToken(null)
	isAuthenticated.value = false
	user.value = null
},

getToken() {
	return localStorage.getItem(TOKEN_KEY)
},

async init() {
	const token = this.getToken()
	if (token) {
	setAxiosToken(token)
	isAuthenticated.value = true
	try {
		await fetchUser()
	} catch (e) {
		localStorage.removeItem(TOKEN_KEY)
		setAxiosToken(null)
		isAuthenticated.value = false
		user.value = null
	}
	} else {
	isAuthenticated.value = false
	user.value = null
	}
},
}
