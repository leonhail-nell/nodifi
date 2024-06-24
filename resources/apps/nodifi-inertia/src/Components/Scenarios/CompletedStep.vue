<script setup lang="ts">
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import Button from 'primevue/button';

function onViewScenarios() {
  router.visit(route('inertia.scenarios.index'));
}

function onNewScenario() {
  router.visit(route('inertia.scenarios.create'));
}
</script>

<template>
  <div class="mx-auto flex min-w-3xl flex-col items-center rounded-md bg-primary-100 py-6">
    <div class="mb-6 text-xl font-bold text-primary-600">Your scenario has been created.</div>
    <div class="flex gap-6">
      <Button @click="onViewScenarios" label="View Scenarios" />
      <Button @click="onNewScenario" label="Create New Scenario" />
    </div>
  </div>
</template>
