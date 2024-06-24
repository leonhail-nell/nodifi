<script setup lang="ts">
import { EmploymentDetailsTable } from '@/Components';
import { IncomeSituations } from '@/Constants';
import { convertMonthsToYearsAndMonths } from '@/Services/string';
import { computed } from 'vue';

const props = defineProps<{
  person: App.Data.Applications.PersonData & {
    incomes: App.Data.Applications.IncomeData[];
    occupancies: App.Data.Applications.OccupancyData[];
    details?: App.Data.Applications.RoleData;
  };
}>();

const currentIncomes = computed(() =>
  props.person.incomes.filter((i) => i.incomeSituation === IncomeSituations.Current)
);

const previousIncomes = computed(() =>
  props.person.incomes.filter((i) => i.endDate && i.incomeSituation !== IncomeSituations.Current)
);

const totalEmploymentTerm = computed(() => {
  return props.person.incomes.reduce((acc, curr) => acc + (curr.estimatedTermInMonths || 0), 0);
});
</script>

<template>
  <div>
    <div class="mb-4 flex items-center justify-between">
      <p class="flex-2 text-2xl font-bold">Current</p>
      <div class="flex flex-1 items-center justify-end">
        <div class="mx-2 rounded border border-gray-200 p-2">
          <p class="text-md font-light text-gray-800">Total Employment:</p>
          <p class="font-bold">{{ convertMonthsToYearsAndMonths(totalEmploymentTerm) }}</p>
        </div>
        <div class="mx-2 rounded border border-gray-200 p-2">
          <p class="text-md font-light">Total Monthly Income:</p>
          <p class="font-bold">{{ person.totalMonthlyIncome?.currency }}</p>
        </div>
      </div>
    </div>
    <EmploymentDetailsTable :items="currentIncomes" />
  </div>

  <div v-if="previousIncomes.length">
    <div class="mb-4 mt-10 flex items-center justify-between">
      <p class="flex-2 text-2xl font-bold">Previous</p>
    </div>
    <EmploymentDetailsTable :items="previousIncomes" />
  </div>
</template>
