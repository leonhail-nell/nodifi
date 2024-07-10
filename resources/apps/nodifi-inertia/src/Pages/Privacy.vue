<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
  notFound: boolean;
  signed: boolean;
}>();
</script>

<template>
  <Head title="Privacy Consent" />
  <div>
    <p v-if="notFound" class="mb-2">Privacy Consent Not Found.</p>
    <p v-if="signed" class="mb-2">Thankyou for signing your Privacy Consent.</p>
  </div>
</template>
