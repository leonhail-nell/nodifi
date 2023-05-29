<script setup lang="ts">
import { ActivePipelineChart, InformationDisplayBlock, StatCard } from '@/Components';
import useSharedData from '@/Composables/useSharedData';
import { DefaultLayout } from '@/Layouts';
import { nodifiCloudTld } from '@/Services/domain';
import { CheckBadgeIcon, DocumentTextIcon } from '@heroicons/vue/24/outline';
import { ChatBubbleLeftEllipsisIcon } from '@heroicons/vue/24/solid';
import { Head, router } from '@inertiajs/vue3';
import Dropdown from 'primevue/dropdown';
import { ref } from 'vue';

const { tenant } = useSharedData();

const props = defineProps<{ dashboard: App.Data.Dashboard.Dashboard }>();

defineOptions({ layout: DefaultLayout });

type Period = {
  id: number;
  label: string;
  value: {
    interval: number;
    unit: string;
  };
};

const stats = ref([
  {
    name: 'Applications',
    stat: props.dashboard.metrics.applications.label,
    color: 'bg-primary-200',
    icon: DocumentTextIcon,
  },
  {
    name: 'Settlements',
    stat: props.dashboard.metrics.settlements.label,
    color: 'bg-primary-400',
    icon: CheckBadgeIcon,
  },
]);
const selectedPeriod = ref<Period>({ id: 3, label: 'Last 12 Months', value: { interval: 1, unit: 'year' } });

const graphData = [
  {
    label: 'Review',
    value: Number(props.dashboard.pipeline.review.label),
    color: '--primary-color-200',
    bgColor: 'bg-primary-200',
  },
  {
    label: 'Submitted',
    value: Number(props.dashboard.pipeline.review.label),
    color: '--primary-color-400',
    bgColor: 'bg-primary-400',
  },
  {
    label: 'Approved',
    value: Number(props.dashboard.pipeline.review.label),
    color: '--primary-color-600',
    bgColor: 'bg-primary-600',
  },
  {
    label: 'Committed',
    value: Number(props.dashboard.pipeline.review.label),
    color: '--primary-color-800',
    bgColor: 'bg-primary-800',
  },
];

function onChange(event: Period) {
  router.reload({
    data: event.value,
  });
  selectedPeriod.value = event;
}

function onClickRunQuote() {
  window.location.assign(
    `https://${tenant.domain.split('.')[0] ?? 'nodifi'}.${nodifiCloudTld(window.location.href)}/quote`
  );
}

function onClickStartApp() {
  window.location.assign(
    `https://${tenant.domain.split('.')[0] ?? 'nodifi'}.${nodifiCloudTld(window.location.href)}/startapp`
  );
}
</script>

<template>
  <Head title="Home" />
  <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
    <div class="col-span-6 md:col-span-12">
      <div class="text-4xl font-bold text-gray-800">{{ dashboard.greeting }}</div>
    </div>
    <div class="col-span-6 md:col-span-6">
      <div class="mb-2 flex">
        <h3 class="bold h-fit self-end text-2xl text-gray-600 drop-shadow-md">Overview</h3>
        <div class="ml-auto">
          <Dropdown
            input-class="w-32"
            :model-value="selectedPeriod"
            :options="[
              { id: 1, label: 'Last 30 Days', value: { interval: 30, unit: 'day' } },
              { id: 2, label: 'Last 60 Days', value: { interval: 60, unit: 'day' } },
              { id: 3, label: 'Last 12 Months', value: { interval: 1, unit: 'year' } },
            ]"
            option-label="label"
            class="md:w-14rem w-full"
            @update:model-value="onChange"
          />
        </div>
      </div>
      <div class="grid grid-cols-4 gap-4">
        <StatCard
          v-for="item in stats"
          :key="item.name"
          class="col-span-4 md:col-span-2"
          :name="item.name"
          :value="item.stat"
          :icon="item.icon"
        />
        <div class="col-span-4 rounded-xl bg-white p-6 shadow-md">
          <ActivePipelineChart :data="graphData" />
        </div>
      </div>
    </div>
    <div class="col-span-6 flex w-full flex-col gap-y-10 md:col-span-6 md:flex-row md:gap-x-6 md:gap-y-0">
      <InformationDisplayBlock
        class="basis-1/2"
        title="Run a quote"
        primary-text="Go Now"
        description="Consumer secured and Commercial secured"
        :icon="ChatBubbleLeftEllipsisIcon"
        @click="onClickRunQuote"
      />
      <InformationDisplayBlock
        class="basis-1/2"
        title="Start an Application"
        primary-text="Go Now"
        description="Consumer Asset, Commercial assets, Business funding and Personal Loans"
        :icon="DocumentTextIcon"
        @click="onClickStartApp"
      />
    </div>
  </div>
</template>
