<script setup lang="ts">
import { DropdownMenu } from '@/Components/Common';
import { Filters } from '@/Components/MyApps';
import useErrors from '@/Composables/useErrors';
import { usePaginatedReloads } from '@/Composables/usePaginatedReloads';
import { formatDate } from '@/Services/string';
import type { Paginator } from '@/Types';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import type { MenuItem } from 'primevue/menuitem';
import { onMounted } from 'vue';

withDefaults(
  defineProps<{
    applications: Paginator<App.Data.Applications.ApplicationData>;
    users: Array<App.Data.UserListData>;
    items: Array<MenuItem>;
    hideSubmitted?: boolean;
    hideArchived?: boolean;
  }>(),
  {
    hideSubmitted: false,
    hideArchived: false,
  }
);

const { toastErrors } = useErrors();
const { onPageChanged, onSortChanged, reload, data } = usePaginatedReloads<{
  filter?: string;
  user?: string;
}>('applications', {
  filter: undefined,
  user: undefined,
});

onMounted(() => toastErrors());

function onFilterName(name: string) {
  data.value.page = 1;
  data.value.filter = name;
  reload(['applications']);
}

function onFilterUser(user?: string) {
  data.value.page = 1;
  data.value.user = user;
  reload(['applications']);
}

function onClearFilter() {
  data.value.filter = undefined;
  data.value.user = undefined;
  reload(['applications']);
}
</script>

<template>
  <DataTable
    :value="applications.data"
    :first="applications.meta?.from ?? 1"
    :total-records="applications.meta?.total"
    :rows="applications.meta?.per_page"
    :sort-field="data.sort"
    :sort-order="Number(data.order)"
    @page="onPageChanged"
    @sort="onSortChanged"
    scrollable
    scroll-height="flex"
    paginator
    lazy
  >
    <template #header>
      <Filters
        :users="users"
        :default-name-filter="data.filter"
        :default-user-filter="data.user"
        @filtered-name="onFilterName"
        @filtered-user="onFilterUser"
        @filters-cleared="onClearFilter"
      />
    </template>
    <template #empty>No applications found.</template>
    <template #loading>Loading application data...</template>
    <Column field="user" header="User"></Column>
    <Column header="Name">
      <template #body="slotProps">
        <div class="">
          <div class="-mb-1 text-xs font-bold uppercase tracking-widest">
            {{ slotProps.data.referralType }}
          </div>
          <div class="text-lg font-bold">{{ slotProps.data.name }}</div>
        </div>
      </template>
    </Column>
    <Column v-if="!hideSubmitted" header="Submitted">
      <template #body="slotProps">{{
        formatDate('dd / MM / yy', slotProps.data.submittedToLenderAt ?? slotProps.data.submittedToAssisterAt)
      }}</template>
    </Column>
    <Column field="created_at" header="Created" sortable>
      <template #body="slotProps">{{ formatDate('dd / MM / yy', slotProps.data.createdAt) }}</template>
    </Column>
    <Column field="updated_at" header="Updated" sortable>
      <template #body="slotProps">{{ formatDate('dd / MM / yy', slotProps.data.updatedAt) }}</template>
    </Column>
    <Column v-if="!hideArchived" field="archived_at" header="Archived" sortable>
      <template #body="slotProps">{{ formatDate('dd / MM / yy', slotProps.data.archivedAt) }}</template>
    </Column>
    <Column>
      <template #body>
        <div class="flex justify-end">
          <DropdownMenu :items="items" />
        </div>
      </template>
    </Column>
  </DataTable>
</template>
