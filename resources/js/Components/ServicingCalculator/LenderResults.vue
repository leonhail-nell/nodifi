<script setup lang="ts">
import { Logo } from '@/Components';
import { fromLenderSlug } from '@/Services/logo';
import { CheckCircleIcon, InformationCircleIcon } from '@heroicons/vue/20/solid';
import { BarsArrowDownIcon, BarsArrowUpIcon } from '@heroicons/vue/24/outline';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import InputSwitch from 'primevue/inputswitch';
import { computed, ref } from 'vue';

const isAscending = ref(true);
const showPassOnly = ref(false);

const props = defineProps<{
  lenders: App.Data.ServicingCalculator.LenderData[];
}>();

const parsedLenders = computed(() => {
  return props.lenders
    .filter((item: App.Data.ServicingCalculator.LenderData) => (showPassOnly.value ? item.serviceable : true))
    .sort((a, b) => {
      return isAscending.value
        ? parseInt(a.surplus.value) - parseInt(b.surplus.value)
        : parseInt(b.surplus.value) - parseInt(a.surplus.value);
    });
});
</script>

<template>
  <div class="relative mb-4 mt-6">
    <div class="mb-3 flex justify-between">
      <h2 class="break-words text-2xl font-semibold leading-7 tracking-tight text-gray-900">Results</h2>

      <div class="relative flex flex-nowrap items-center gap-2">
        <label>Show <span class="text-green-700">Pass</span> Only</label>
        <InputSwitch v-model="showPassOnly" />
      </div>
    </div>
    <div class="flex justify-between">
      <span class="text-sm text-gray-600">{{ lenders.length }} Results</span>

      <div
        @click="isAscending = !isAscending"
        class="relative flex cursor-pointer select-none flex-nowrap gap-2 transition-all"
      >
        <BarsArrowDownIcon class="h-6 w-6" v-if="isAscending" />
        <BarsArrowUpIcon class="h-6 w-6" v-else />
        <span class="text-sm">Surplus {{ isAscending ? 'Ascending' : 'Descending' }}</span>
      </div>
    </div>
  </div>
  <DataTable
    id="lendersTable"
    :pt="{ wrapper: () => ({ class: '!h-[calc(100vh-265px)]' }) }"
    :value="parsedLenders"
    scrollable
  >
    <Column field="lender" header="Lender">
      <template #body="slotProps">
        <Logo
          v-if="fromLenderSlug(slotProps.data.logo.replace('lender-logo-', '')) !== 'nodifi'"
          class="h-5"
          :logo="fromLenderSlug(slotProps.data.logo.replace('lender-logo-', ''))"
        />
        <span v-else class="text-sm">{{ slotProps.data.lender }}</span>
      </template>
    </Column>
    <Column field="result" header="Result">
      <template #body="slotProps">
        <span
          class="flex flex-nowrap items-center gap-2 text-sm font-semibold text-green-700"
          v-if="slotProps.data.serviceable"
        >
          <CheckCircleIcon class="h-5 w-5" />

          Passed</span
        >
        <span class="flex flex-nowrap items-center gap-2 text-sm font-semibold text-orange-400" v-else>
          <InformationCircleIcon class="h-5 w-5" />

          Warning</span
        >
      </template></Column
    >
    <Column field="surplus" header="Surplus">
      <template #body="slotProps">
        {{ slotProps.data.surplus.currency }}
      </template>
    </Column>
  </DataTable>
</template>
