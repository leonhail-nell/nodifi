<script setup lang="ts">
import { DefaultLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: DefaultLayout });
</script>

<template>
  <Head title="Home" />
  <button
    @click="
      () => {
        new Error('debug error');
      }
    "
  >
    Error!
  </button>
</template>
