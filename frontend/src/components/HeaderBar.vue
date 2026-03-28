<template>
    <v-app-bar>
        <!-- 左端 -->
        <v-toolbar-title>EC Store</v-toolbar-title>
        <v-spaver />
        <!-- 右端メニュー -->
        <v-btn text to="/">Home</v-btn>
        <v-btn text to="/products">Products</v-btn>
        <v-btn text to="/cart">Cart</v-btn>
        <v-btn text to="/about">About</v-btn>
        <v-btn text to="/login">Login</v-btn>
        <v-btn text to="/register">Register</v-btn>
    </v-app-bar>
</template>

<script setup lang="ts">
</script>

<style>
</style>