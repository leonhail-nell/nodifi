<script setup lang="ts">
import { ApplicationCard, Filters, Page } from '@/Components/MyApps';
import useErrors from '@/Composables/useErrors';
import useInertiaReloads from '@/Composables/useInertiaReloads';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import { computed, onMounted } from 'vue';

const props = defineProps<{
  reviewApplications: Array<App.Data.Applications.ApplicationData>;
  submittedApplications: Array<App.Data.Applications.ApplicationData>;
  approvedApplications: Array<App.Data.Applications.ApplicationData>;
  committedApplications: Array<App.Data.Applications.ApplicationData>;
  totalReviewApplications: number;
  totalSubmittedApplications: number;
  totalApprovedApplications: number;
  totalCommittedApplications: number;
  users: Array<App.Data.UserListData>;
}>();

const columns = computed(() => ({
  review: {
    data: props.reviewApplications,
    total: props.totalReviewApplications,
    title: 'Review',
    name: 'reviewApplications',
  },
  submitted: {
    data: props.submittedApplications,
    total: props.totalSubmittedApplications,
    title: 'Submitted',
    name: 'submittedApplications',
  },
  approved: {
    data: props.approvedApplications,
    total: props.totalApprovedApplications,
    title: 'Approved',
    name: 'approvedApplications',
  },
  committed: {
    data: props.committedApplications,
    total: props.totalCommittedApplications,
    title: 'Committed',
    name: 'committedApplications',
  },
}));

const reloadList = [
  'reviewApplications',
  'totalReviewApplications',
  'submittedApplications',
  'totalSubmittedApplications',
  'approvedApplications',
  'totalApprovedApplications',
  'committedApplications',
  'totalCommittedApplications',
];

const { toastErrors } = useErrors();
const { reload, data } = useInertiaReloads<{
  review?: number;
  submitted?: number;
  approved?: number;
  committed?: number;
  filter?: string;
  user?: string;
}>({
  review: 10,
  submitted: 10,
  approved: 10,
  committed: 10,
  filter: undefined,
  user: undefined,
});

onMounted(() => toastErrors());

function onFilterName(name: string) {
  data.value.filter = name;
  reload(reloadList);
}

function onFilterUser(user?: string) {
  data.value.user = user ?? '';
  reload(reloadList);
}

function onClearFilter() {
  data.value.filter = '';
  data.value.user = '';
  reload(reloadList);
}

function onLoadMore(column: 'review' | 'submitted' | 'approved' | 'committed') {
  data.value[column] = Number(data.value[column]) + 10;
  reload([columns.value[column].name]);
}
</script>

<template>
  <Page title="Submissions" tab="Submissions">
    <div class="flex h-full flex-col">
      <div class="flex-initial">
        <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
          <div class="col-span-12">
            <div class="border-y border-gray-200 bg-gray-50 p-4">
              <Filters
                :users="users"
                :default-name-filter="data.filter"
                :default-user-filter="data.user"
                @filtered-name="onFilterName"
                @filtered-user="onFilterUser"
                @filters-cleared="onClearFilter"
              />
            </div>
            <div
              class="mb-4 grid grid-cols-4 items-center justify-center gap-4 border-y border-gray-200 bg-gray-50 py-6 text-center text-xl font-bold"
            >
              <div v-for="(column, name) in columns" :key="name" class="flex items-center justify-center">
                {{ column.title }}
                <Badge class="ml-1" severity="primary" :value="column.total" />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex-auto overflow-auto">
        <div class="grid grid-cols-4 gap-4">
          <div v-for="(column, name) in columns" class="grid grid-cols-1 gap-4" :key="name">
            <div class="">
              <ApplicationCard
                class="mb-4"
                v-for="application in column.data"
                :application="application"
                :key="application.id"
              />
              <div v-if="Number(data[name]) < column.total" class="my-8 flex justify-center">
                <Button @click="() => onLoadMore(name)" rounded raised size="small" label="Load More" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Page>
</template>
