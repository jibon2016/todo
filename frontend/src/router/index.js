import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import auth from '../services/auth'

// lazy-loaded auth views
const LoginView = () => import('../views/LoginView.vue')
const RegisterView = () => import('../views/RegisterView.vue')

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
      meta: { requiresAuth: true },
    },
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: { requiresGuest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: RegisterView,
      meta: { requiresGuest: true },
    },
    // {
    //   path: '/about',
    //   name: 'about',
    //   // route level code-splitting
    //   // this generates a separate chunk (About.[hash].js) for this route
    //   // which is lazy-loaded when the route is visited.
    //   component: () => import('../views/AboutView.vue'),
    // },
  ],
})

// initialize auth token (sets axios header if token present)
auth.init()

router.beforeEach((to, from, next) => {
  const isAuth = !!auth.isAuthenticated?.value
  if (to.meta?.requiresAuth && !isAuth) {
    return next({ name: 'login' })
  }
  if (to.meta?.requiresGuest && isAuth) {
    return next({ name: 'home' })
  }
  return next()
})

export default router
