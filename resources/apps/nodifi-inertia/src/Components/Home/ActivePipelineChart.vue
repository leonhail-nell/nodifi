<script setup lang="ts">
import Chart from 'primevue/chart';
import { computed, onMounted, ref } from 'vue';

const LABEL = ['Review', 'Submitted', 'Approved', 'Committed'];
const BACKGROUND_COLOR = ['bg-primary-200', 'bg-primary-400', 'bg-primary-600', 'bg-primary-800'];
const CHART_COLOR = ['--primary-color-200', '--primary-color-400', '--primary-color-600', '--primary-color-800'];

const props = defineProps<{ data: number[] }>();

onMounted(() => {
  chartData.value = setChartData();
});

const chartData = ref();
const chartOptions = ref({
  maintainAspectRatio: false,
});

const dataAvailable = computed(() => {
  return !props.data.every((d) => d === 0);
});

const setChartData = () => {
  const documentStyle = getComputedStyle(document.body);
  const colors = CHART_COLOR.map((color) => documentStyle.getPropertyValue(color));

  return {
    datasets: [
      {
        data: dataAvailable.value ? props.data.map((data) => data) : [1, 1, 1, 1],
        backgroundColor: colors,
        hoverBackgroundColor: colors,
      },
    ],
  };
};
</script>

<template>
  <div class="my-8 flex grow flex-col">
    <h2 class="text-2xl font-bold text-gray-800">Active Pipeline</h2>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
      <div class="relative flex-1">
        <Chart type="pie" class="h-64" :data="chartData" :options="chartOptions" />
        <div
          v-if="!dataAvailable"
          class="absolute left-0 top-0 flex h-full w-full items-center justify-center rounded-lg bg-white/75"
        >
          <div class="mt-2 rounded-md bg-white p-2 text-center text-xl font-semibold text-gray-600 xl:text-xl">
            No Data Available
          </div>
        </div>
      </div>
      <div class="flex w-full flex-row gap-4 self-start rounded-md bg-secondary-500 p-4">
        <div v-for="(d, idx) in data" :key="LABEL[idx]" class="overflow-hidden">
          <div class="truncate text-sm font-medium text-white">
            {{ LABEL[idx] }}<span class="ml-1 inline-block rounded-3xl p-1" :class="[BACKGROUND_COLOR[idx]]" />
          </div>
          <dd class="mt-1 text-2xl font-semibold tracking-tight text-white">{{ d }}</dd>
        </div>
      </div>
    </div>
  </div>
</template>
