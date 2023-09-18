<script setup lang="ts">
import { ApplicationDropdownMenu, ApplicationsTable, Page } from '@/Components';
import type { Paginator } from '@/Types';

defineProps<{
  applications: Paginator<App.Data.Applications.ApplicationData>;
  users: Array<App.Data.UserListData>;
}>();
</script>

<template>
  <Page title="Archived Applications" tab="Archived">
    <ApplicationsTable :applications="applications" :users="users">
      <template #menu="data">
        <ApplicationDropdownMenu :application="data.application" />
      </template>
    </ApplicationsTable>
  </Page>
</template>
