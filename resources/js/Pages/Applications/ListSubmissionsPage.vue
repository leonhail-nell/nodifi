<script setup lang="ts">
import { ApplicationCard, Filters, PageContainer, Tabs, Title } from '@/Components';
import { useErrors, useInertiaReloads } from '@/Composables';
import { MyAppsPages } from '@/Constants';
import { Head } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import { computed, onMounted, ref } from 'vue';

const props = defineProps<{
  reviewApplications: Array<App.Data.Applications.ApplicationListData>;
  submittedApplications: Array<App.Data.Applications.ApplicationListData>;
  approvedApplications: Array<App.Data.Applications.ApplicationListData>;
  committedApplications: Array<App.Data.Applications.ApplicationListData>;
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

const tabs = ref([
  { label: MyAppsPages.Scenarios, route: route('inertia.scenarios.index') },
  { label: MyAppsPages.Quotes, route: route('inertia.quotes.index') },
  { label: MyAppsPages.Drafts, route: route('inertia.applications.drafts') },
  { label: MyAppsPages.Submissions, route: route('inertia.applications.submissions') },
  { label: MyAppsPages.Settled, route: route('inertia.applications.settled') },
  { label: MyAppsPages.Lost, route: route('inertia.applications.lost') },
  { label: MyAppsPages.Archived, route: route('inertia.applications.archived') },
]);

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
  <Head title="Submissions" />

  <PageContainer>
    <Title page="MyApps" sub-page="Submissions" />

    <Tabs :tabs="tabs" selected="Submissions" />

    <div class="flex h-full flex-col">
      <Filters
        :users="users"
        :default-name-filter="data.filter"
        :default-user-filter="data.user"
        @filtered-name="onFilterName"
        @filtered-user="onFilterUser"
        @filters-cleared="onClearFilter"
      />

      <div class="grid h-full grid-cols-4 gap-4">
        <div v-for="(column, name) in columns" :key="name">
          <div class="mt-5 flex flex-col gap-y-4 rounded-md bg-slate-200 p-4">
            <div class="flex items-center justify-between">
              <p class="font-bold">{{ column.title }}</p>
              <Badge class="ml-1" severity="primary" :value="column.total" />
            </div>
            <div class="h-full overflow-auto">
              <ApplicationCard
                class="mb-4"
                v-for="application in column.data"
                :application="application"
                :key="application.id"
              />
            </div>
          </div>
          <div v-if="Number(data[name]) < column.total" class="my-8 flex justify-center">
            <Button @click="() => onLoadMore(name)" rounded raised size="small" label="Load More" />
          </div>
        </div>
      </div>
    </div>
  </PageContainer>
</template>
