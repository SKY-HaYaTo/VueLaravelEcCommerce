<template>
  <v-app>
    <HeaderBar />
    <v-main>
      <router-view />
    </v-main>
  </v-app>
</template>

<script setup lang="ts">
import HeaderBar from './components/HeaderBar.vue'
</script>