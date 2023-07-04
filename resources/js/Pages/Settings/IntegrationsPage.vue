<script setup lang="ts">
import { Integrations } from '@/Components/Integrations';
import { Head } from '@inertiajs/vue3';

defineProps<{
  connectorTypes: App.Data.Integrations.ConnectorType[];
  userConnectors: App.Data.Integrations.Connector[];
}>();
</script>

<template>
  <div>
    <Head title="Integration Settings" />

    <Integrations :connector-types="connectorTypes" :user-connectors="userConnectors" />
  </div>
</template>
