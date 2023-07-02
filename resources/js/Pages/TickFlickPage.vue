<script setup lang="ts">
import { TickFlick } from '@/Components/TickFlick';
import { Head } from '@inertiajs/vue3';

defineProps<{ users: App.Data.UserListData[]; success: boolean }>();
</script>

<template>
  <Head title="Tick N Flick" />
  <div>
    <TickFlick :users="users" :success="success"></TickFlick>
  </div>
</template>
