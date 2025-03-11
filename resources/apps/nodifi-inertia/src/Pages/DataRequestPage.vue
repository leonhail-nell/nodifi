<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { DataRequest } from '@nodifi/ui';
</script>

<template>
  <Head title="Data Request" />
  <ReactWrapper :component="DataRequest" />
</template>
