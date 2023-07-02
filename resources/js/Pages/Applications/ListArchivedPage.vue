<script setup lang="ts">
import { ApplicationsTable, Page } from '@/Components/MyApps';
import { Paginator } from '@/Types';

defineProps<{
  applications: Paginator<App.Data.Applications.ApplicationData>;
  users: Array<App.Data.UserListData>;
}>();
</script>

<template>
  <Page title="Archived Applications" tab="Archived">
    <ApplicationsTable :applications="applications" :users="users" :items="[{ label: 'Unarchive' }]" />
  </Page>
</template>
