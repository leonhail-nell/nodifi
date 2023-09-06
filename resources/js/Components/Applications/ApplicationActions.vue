<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';

defineProps<{
  guid: string;
}>();
</script>

<template>
  <div>
    <Button class="!mx-1" label="Invite" @click="() => router.visit(route('inertia.applications.show', guid))" />
    <Button class="!mx-1" label="Edit" @click="() => router.visit(route('inertia.applications.show', guid))" />
  </div>
</template>
