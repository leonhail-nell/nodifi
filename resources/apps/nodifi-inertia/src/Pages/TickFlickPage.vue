<script setup lang="ts">
import { TickFlick } from '@/Components';
import { Head } from '@inertiajs/vue3';

defineProps<{ success: boolean }>();
</script>

<template>
  <Head title="New Tick n Flick" />
  <div>
    <TickFlick :success="success"></TickFlick>
  </div>
</template>
