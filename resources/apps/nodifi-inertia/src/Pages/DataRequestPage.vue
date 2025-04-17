<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { DataRequest } from '@nodifi/features';
</script>

<template>
  <Head title="Data Request" />
  <ReactWrapper :component="DataRequest" />
</template>
