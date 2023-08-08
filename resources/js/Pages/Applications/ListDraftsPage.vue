<script setup lang="ts">
import { ApplicationsTable, Page } from '@/Components/MyApps';
import type { Paginator } from '@/Types';

defineProps<{
  applications: Paginator<App.Data.Applications.ApplicationData>;
  users: Array<App.Data.UserListData>;
}>();
</script>

<template>
  <Page title="Drafts" tab="Drafts">
    <ApplicationsTable
      hide-submitted
      hide-archived
      :applications="applications"
      :users="users"
      :items="[{ label: 'Edit' }, { label: 'Print' }, { label: 'Copy' }, { label: 'Archive' }, { label: 'Files' }]"
    />
  </Page>
</template>
