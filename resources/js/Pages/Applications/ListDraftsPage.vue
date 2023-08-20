<script setup lang="ts">
import { ApplicationsTable, Page } from '@/Components';
import DropdownMenu from '@/Components/Common/DropdownMenu.vue';
import type { Paginator } from '@/Types';
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';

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
    >
      <template #menu="slotProps">
        <DropdownMenu
          :items="[
            {
              label: 'Edit',
              command: () => router.visit(route('inertia.applications.show', slotProps.application.guid)),
            },
            { label: 'Print' },
            { label: 'Copy' },
            { label: 'Archive' },
            { label: 'Files' },
          ]"
        />
      </template>
    </ApplicationsTable>
  </Page>
</template>
