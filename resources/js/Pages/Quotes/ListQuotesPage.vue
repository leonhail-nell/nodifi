<script setup lang="ts">
import { DropdownMenu } from '@/Components/Common';
import { Filters, Page } from '@/Components/MyApps';
import useErrors from '@/Composables/useErrors';
import { usePaginatedReloads } from '@/Composables/usePaginatedReloads';
import useSharedData from '@/Composables/useSharedData';
import { formatDate } from '@/Services/string';
import type { Paginator } from '@/Types';
import { router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { useConfirm } from 'primevue/useconfirm';
import { onMounted } from 'vue';

defineProps<{
  quotes: Paginator<App.Data.Quotes.QuoteSettingData>;
  users: Array<App.Data.UserListData>;
}>();

const confirm = useConfirm();
const { tenant } = useSharedData();
const { toastErrors } = useErrors();
const { onPageChanged, onSortChanged, reload, data } = usePaginatedReloads<{
  filter?: string;
  user?: string;
}>('quotes', {
  filter: undefined,
  user: undefined,
});

onMounted(() => toastErrors());

function onFilterName(name: string) {
  data.value.page = 1;
  data.value.filter = name;
  reload(['quotes']);
}

function onFilterUser(user?: string) {
  data.value.page = 1;
  data.value.user = user;
  reload(['quotes']);
}

function onClearFilter() {
  data.value.filter = undefined;
  data.value.user = undefined;
  reload(['quotes']);
}

function onDelete(quoteSettingId: number) {
  confirm.require({
    header: 'Confirm Delete',
    message: 'Are you sure you want to delete this quote?',
    accept: () => router.delete(route('inertia.quotes.destroy', quoteSettingId)),
  });
}

function onEdit(quoteSettingId: number) {
  window.location.assign(`${tenant.nodifiCloudUrl}/nodifi/quote/${quoteSettingId}`);
}
</script>

<template>
  <Page title="Quotes" tab="Quotes">
    <DataTable
      :value="quotes.data"
      :first="quotes.meta?.from ?? 1"
      :total-records="quotes.meta?.total"
      :rows="quotes.meta?.per_page"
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
      <template #empty>No quotes found.</template>
      <template #loading>Loading quote data...</template>
      <Column field="user" header="User"></Column>
      <Column header="Name">
        <template #body="slotProps">
          <div class="">
            <div class="-mb-1 text-xs font-bold uppercase tracking-widest">Quote</div>
            <div class="text-lg font-bold">{{ slotProps.data.name }}</div>
          </div>
        </template>
      </Column>
      <Column field="created_at" header="Created" sortable>
        <template #body="slotProps">
          {{ formatDate(`dd / MM / yy`, slotProps.data.createdAt) }}
        </template>
      </Column>
      <Column field="updated_at" header="Updated" sortable>
        <template #body="slotProps">
          {{ formatDate('dd / MM / yy', slotProps.data.updatedAt) }}
        </template>
      </Column>
      <Column>
        <template #body="slotProps">
          <div class="flex justify-end">
            <DropdownMenu
              :items="[
                { label: 'Edit', command: () => onEdit(slotProps.data.id) },
                { label: 'Delete', command: () => onDelete(slotProps.data.id) },
              ]"
            />
          </div>
        </template>
      </Column>
    </DataTable>
  </Page>
</template>
