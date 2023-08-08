<script setup lang="ts">
import { ApplicationsTable, Page } from '@/Components/MyApps';
import type { Paginator } from '@/Types';

defineProps<{
  applications: Paginator<App.Data.Applications.ApplicationData>;
  users: Array<App.Data.UserListData>;
}>();
</script>

<template>
  <Page title="Settled Applications" tab="Settled">
    <ApplicationsTable
      hide-archived
      :applications="applications"
      :users="users"
      :items="[{ label: 'Print' }, { label: 'Copy' }, { label: 'Files' }, { label: 'Archive' }, { label: 'Messages' }]"
    />
  </Page>
</template>
