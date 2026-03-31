import { createRouter, createWebHistory } from 'vue-router'

const routes = [
    {path:'/',component:()=>import('@/views/HomeView.vue')},
    { path: '/products', component: () => import('@/views/ProductsView.vue') },
    { path: '/cart', component: () => import('@/views/CartView.vue') },
    { path: '/about', component: () => import('@/views/AboutView.vue') },
    { path: '/login', component: () => import('@/views/LoginView.vue') },
    { path: '/register', component: () => import('@/views/RegisterView.vue') },
    { path: '/systemUserLogin', component: () => import('@/views/SystemAdminUserLoginView.vue') },
    { path: '/systemUserRegister', component: () => import('@/views/SystemAdminUserRegisterView.vue') },// SystemAdminUserRegisterView
    { path: '/systemCreateProduct', component: () => import('@/views/SystemCreateProductView.vue') },
    { path: '/systemEditProduct/:id', component: () => import('@/views/SystemEditProductView.vue') },
    { path: '/systemAllReadProducts', component: () => import('@/views/SystemReadProductListView.vue') },
    { path: '/productDetail/:id', component: () => import('@/views/ProductDetailView.vue') },
]

export default createRouter({
    history: createWebHistory(),
    routes,
})