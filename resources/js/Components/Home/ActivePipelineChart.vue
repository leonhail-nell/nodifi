<script setup lang="ts">
import Chart from 'primevue/chart';
import { computed, onMounted, ref } from 'vue';

type GraphData = {
  label: string;
  value: number;
  color: string;
  bgColor: string;
};

const props = defineProps<{ data: GraphData[] }>();

onMounted(() => {
  chartData.value = setChartData();
});

const chartData = ref();
const chartOptions = ref({
  maintainAspectRatio: false,
});

const dataAvailable = computed(() => {
  return props.data.every((d) => d.value !== 0);
});

const setChartData = () => {
  const documentStyle = getComputedStyle(document.body);

  return {
    datasets: [
      {
        data: dataAvailable.value ? props.data.map((data) => data.value) : [1, 1, 1, 1],
        backgroundColor: props.data.map((data) => documentStyle.getPropertyValue(data.color)),
        hoverBackgroundColor: props.data.map((data) => documentStyle.getPropertyValue(data.color)),
      },
    ],
  };
};
</script>

<template>
  <div>
    <h2 class="text-lg text-gray-800">Active Pipeline</h2>
    <div class="flex flex-col rounded-xl">
      <div class="grid grid-cols-4 flex-row items-center gap-4">
        <div class="relative col-span-2">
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
        <div class="col-span-2">
          <div class="flex flex-col gap-4">
            <div v-for="d in data" :key="d.label" class="overflow-hidden">
              <div class="truncate text-sm font-medium text-gray-500">
                {{ d.label }}<span class="ml-1 inline-block rounded-3xl p-1" :class="[d.bgColor]" />
              </div>
              <dd class="mt-1 text-2xl font-semibold tracking-tight text-gray-900">{{ d.value }}</dd>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
