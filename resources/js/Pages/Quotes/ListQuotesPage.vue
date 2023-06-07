<script setup lang="ts">
import { DropdownMenu, MyAppsTabs } from '@/Components/Common';
import useErrors from '@/Composables/useErrors';
import { usePaginatedReloads } from '@/Composables/usePaginatedReloads';
import useSharedData from '@/Composables/useSharedData';
import { Paginator } from '@/Types';
import { Head, router } from '@inertiajs/vue3';
import { formatDistance } from 'date-fns';
import { debounce } from 'lodash';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dropdown, { DropdownChangeEvent } from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { useConfirm } from 'primevue/useconfirm';
import { onMounted, ref } from 'vue';

defineProps<{
  quotes: Paginator<App.Data.Quotes.QuoteSettingData>;
  users: Array<App.Data.UserData>;
}>();

const confirm = useConfirm();
const { tenant } = useSharedData();
const { toastErrors } = useErrors();
const { onPageChanged, onSortChanged, reload, data } = usePaginatedReloads('quotes', {
  filter: '',
  user: undefined,
});

const nameFilter = ref(data.value.filter);
const userFilter = ref<string | undefined>(data.value.user);

onMounted(() => toastErrors());

const onFilterName = debounce(() => {
  data.value.page = '1';
  data.value.filter = nameFilter.value;
  reload(['quotes']);
}, 400);

function onFilterUser(ev: DropdownChangeEvent) {
  data.value.page = '1';
  data.value.user = ev.value ? ev.value.id : undefined;
  reload(['quotes']);
}

function onClearFilter() {
  data.value.filter = '';
  data.value.user = undefined;
  nameFilter.value = '';
  userFilter.value = undefined;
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
  <Head title="Quotes" />

  <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
    <div class="col-span-12">
      <div class="text-xl font-bold uppercase tracking-widest text-primary-400">MyApps</div>
      <div class="text-4xl font-bold text-gray-800">Quotes</div>
    </div>

    <div class="col-span-12">
      <MyAppsTabs selected="Quotes" />
      <DataTable
        :value="quotes.data"
        :first="quotes.meta?.from ?? 1"
        :total-records="quotes.meta?.total"
        :rows="quotes.meta?.per_page"
        :sort-field="data.sort"
        :sort-order="Number(data.order)"
        @page="onPageChanged"
        @sort="onSortChanged"
        paginator
        lazy
      >
        <template #header>
          <div class="flex flex-col justify-between md:flex-row">
            <div class="flex flex-col items-center md:flex-row">
              <div class="mb-2 md:mb-0">
                <InputText class="h-full" @keyup="onFilterName" v-model="nameFilter" placeholder="Filter name..." />
              </div>
              <div>
                <Dropdown
                  show-clear
                  filter
                  input-class="w-32"
                  placeholder="Filter users..."
                  v-model="userFilter"
                  :options="users"
                  option-label="username"
                  class="md:ml-1"
                  @change="onFilterUser"
                />
              </div>
            </div>
            <div class="mb-2 md:mb-0">
              <Button label="Clear Filters" severity="primary" rounded raised size="small" @click="onClearFilter()" />
            </div>
          </div>
        </template>
        <template #empty>No quotes found.</template>
        <template #loading>Loading quote data...</template>
        <Column field="user" header="User"></Column>
        <Column field="name" header="Name"></Column>
        <Column field="type" header="Type"></Column>
        <Column field="created_at" header="Created" sortable>
          <template #body="slotProps">
            {{ formatDistance(new Date(slotProps.data.created_at), new Date()) }} ago
          </template>
        </Column>
        <Column field="updated_at" header="Updated" sortable>
          <template #body="slotProps">
            {{ formatDistance(new Date(slotProps.data.updated_at), new Date()) }} ago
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
    </div>
  </div>
</template>
