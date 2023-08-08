<script setup lang="ts">
import { ApplicationsTable, Page } from '@/Components/MyApps';
import type { Paginator } from '@/Types';

defineProps<{
  applications: Paginator<App.Data.Applications.ApplicationData>;
  users: Array<App.Data.UserListData>;
}>();
</script>

<template>
  <Page title="Lost Applications" tab="Lost">
    <ApplicationsTable
      hide-archived
      :applications="applications"
      :users="users"
      :items="[{ label: 'Copy' }, { label: 'Archive' }, { label: 'Files' }, { label: 'Messages' }]"
    />
  </Page>
</template>
