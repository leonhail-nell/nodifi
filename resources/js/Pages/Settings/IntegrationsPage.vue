<script setup lang="ts">
import { Integrations, PageContainer, SettingsTabs, Title } from '@/Components';
import { Head } from '@inertiajs/vue3';

defineProps<{
  connectorTypes: App.Data.Integrations.ConnectorType[];
  userConnectors: App.Data.Integrations.Connector[];
}>();
</script>

<template>
  <Head title="Integration Settings" />
  <PageContainer>
    <Title page="Settings" sub-page="Integrations" />

    <SettingsTabs selected="Integrations" />

    <Integrations :connector-types="connectorTypes" :user-connectors="userConnectors" />
  </PageContainer>
</template>
