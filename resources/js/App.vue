<template>
    <div v-if="!auth.isReady" class="flex items-center justify-center min-h-screen">
      <p class="text-gray-500">Loading...</p>
    </div>

    <div v-else id="app" class="min-h-screen bg-gray-100 text-gray-800">
      <!-- rest of your layout -->
    </div>
  </template>

  <script setup>
  import { useAuth } from './composables/useAuth'
  const auth = useAuth()
  </script>
