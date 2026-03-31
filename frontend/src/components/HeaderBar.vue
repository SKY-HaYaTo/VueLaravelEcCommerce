<template>
    <v-app-bar>
        <!-- 左端 -->
        <v-toolbar-title>EC Store</v-toolbar-title>
        <v-spaver />
        <!-- 右端メニュー -->
        <v-btn text to="/">Home</v-btn>
        <!--<v-btn text to="/products">Products</v-btn>-->
        <v-btn text @click="$router.push('/products')">Products</v-btn>
        <v-btn text to="/cart">Cart</v-btn>
        <v-btn text to="/about">About</v-btn>

        <!-- 未ログイン -->
        <template v-if="!auth.isLoggedIn">
            <v-btn text to="/login">Login</v-btn>
            <v-btn text to="/register">Register</v-btn>
        </template>
        <!-- ログイン済み -->
        <template v-else>
        <v-btn text @click="handleLogout">Logout</v-btn>
        </template>
    </v-app-bar>
</template>

<script setup lang="ts">
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const handleLogout = ()=>{
    auth.logout()
    router.push('/login')
}
</script>

<style>
</style>