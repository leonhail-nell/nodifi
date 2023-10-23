<script setup lang="tsx">
import { ActivePipelineChart, InformationDisplayBlock, PageContainer, ReactWrapper, StatCard } from '@/Components';
import { Title } from '@/Components/Common/Page';
import { useSharedData } from '@/Composables';
import { DefaultLayout } from '@/Layouts';
import { CheckBadgeIcon, DocumentTextIcon } from '@heroicons/vue/24/outline';
import { ChatBubbleLeftEllipsisIcon } from '@heroicons/vue/24/solid';
import { Head, router } from '@inertiajs/vue3';
import { BrokerHub } from 'nodifi-react';
import Dropdown from 'primevue/dropdown';
import { computed, ref } from 'vue';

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

const selectedPeriod = ref<Period>({ id: 3, label: 'Last 12 Months', value: { interval: 1, unit: 'year' } });

const graphData = computed(() => {
  return [
    Number(props.dashboard.pipeline.review.label),
    Number(props.dashboard.pipeline.submitted.label),
    Number(props.dashboard.pipeline.approved.label),
    Number(props.dashboard.pipeline.committed.label),
  ];
});

const stats = computed(() => {
  return [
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
  ];
});

function onChange(event: Period) {
  router.reload({
    data: event.value,
    only: ['dashboard'],
  });
  selectedPeriod.value = event;
}

function onClickRunQuote() {
  window.location.assign(`${tenant.nodifiCloudUrl}/quote`);
}

function onClickStartApp() {
  window.location.assign(`${tenant.nodifiCloudUrl}/startapp`);
}
</script>

<template>
  <Head title="Home" />
  <PageContainer>
    <Title :sub-page="dashboard.greeting" page="Home" />
    <div class="col-span-6 md:col-span-6">
      <div class="mb-2 flex">
        <ReactWrapper :component="BrokerHub" />
        <h3 class="bold h-fit self-end text-2xl font-bold text-gray-800">Overview</h3>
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
      <div class="flex flex-wrap">
        <div class="grid w-full grid-cols-1 gap-6 md:grid-cols-2">
          <StatCard
            v-for="item in stats"
            :key="item.name"
            class="col-span-1"
            :name="item.name"
            :value="item.stat"
            :icon="item.icon"
          />
        </div>
        <ActivePipelineChart :data="graphData" />
      </div>
    </div>
    <div class="flex w-full flex-col gap-y-10 md:col-span-6 md:flex-row md:gap-x-6 md:gap-y-0">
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
  </PageContainer>
</template>
