<script setup lang="ts">
import { DefaultLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: DefaultLayout });

const throwError = () => {
  throw new Error('debug');
};
</script>

<template>
  <Head title="Home" />

  <button @click="throwError">Error!</button>
</template>
