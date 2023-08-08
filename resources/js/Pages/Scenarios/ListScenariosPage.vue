<script setup lang="ts">
import { DropdownMenu } from '@/Components/Common';
import { Filters, Page } from '@/Components/MyApps';
import useErrors from '@/Composables/useErrors';
import { usePaginatedReloads } from '@/Composables/usePaginatedReloads';
import { formatDate } from '@/Services/string';
import type { Paginator } from '@/Types';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { onMounted } from 'vue';

defineProps<{
  scenarios: Paginator<App.Data.Scenarios.ScenarioData>;
  users: Array<App.Data.UserListData>;
}>();

const { toastErrors } = useErrors();
const { onPageChanged, onSortChanged, reload, data } = usePaginatedReloads<{
  filter?: string;
  user?: string;
}>('scenarios', {
  filter: undefined,
  user: undefined,
});

onMounted(() => toastErrors());

function onFilterName(name: string) {
  data.value.page = 1;
  data.value.filter = name;
  reload(['scenarios']);
}

function onFilterUser(user?: string) {
  data.value.page = 1;
  data.value.user = user;
  reload(['scenarios']);
}

function onClearFilter() {
  data.value.filter = undefined;
  data.value.user = undefined;
  reload(['scenarios']);
}
</script>

<template>
  <Page title="Scenarios" tab="Scenarios">
    <DataTable
      :value="scenarios.data"
      :first="scenarios.meta?.from ?? 1"
      :total-records="scenarios.meta?.total"
      :rows="scenarios.meta?.per_page"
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
      <template #empty>No scenarios found.</template>
      <template #loading>Loading scenario data...</template>
      <Column field="user" header="User"></Column>
      <Column header="Name">
        <template #body="slotProps">
          <div class="">
            <div class="-mb-1 text-xs font-bold uppercase tracking-widest">Scenario</div>
            <div class="text-lg font-bold">{{ slotProps.data.name }}</div>
          </div>
        </template>
      </Column>
      <Column field="created_at" header="Created" sortable>
        <template #body="slotProps">
          {{ formatDate('dd / MM / yy', slotProps.data.createdAt) }}
        </template>
      </Column>
      <Column field="updated_at" header="Updated" sortable>
        <template #body="slotProps">
          {{ formatDate('dd / MM / yy', slotProps.data.updatedAt) }}
        </template>
      </Column>
      <Column>
        <template #body>
          <div class="flex justify-end">
            <DropdownMenu :items="[{ label: 'Messages' }, { label: 'Convert to Application' }]" />
          </div>
        </template>
      </Column>
    </DataTable>
  </Page>
</template>
