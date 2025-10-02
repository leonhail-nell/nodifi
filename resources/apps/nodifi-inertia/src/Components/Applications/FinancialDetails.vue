<script setup lang="ts">
import { GridItem } from '@/Components';
import { IncomeSituations } from '@/Constants';

defineProps<{
  company: (App.Data.Applications.PersonData & App.Data.Applications.BusinessData) & {
    incomes: App.Data.Applications.IncomeData[];
    occupancies: App.Data.Applications.OccupancyData[];
    details: App.Data.Applications.RoleData;
    people: App.Data.Applications.PersonData[];
    assets: App.Data.Applications.AssetData[];
    liabilities: App.Data.Applications.LiabilityData[];
    expenses: App.Data.Applications.ExpenseData[];
    totalExpenses: App.Data.Applications.TotalExpensesData;
  };
}>();
</script>

<template>
  <div class="my-4 grid grid-cols-4 gap-6">
    <GridItem
      title="Income Verification Method"
      :value="company.incomes.find((i) => i.incomeSituation === IncomeSituations.Current)?.incomeVerificationMethod"
    />
    <GridItem title="Total Revenue" :value="company.totalRevenue.currency" />
    <GridItem title="Total Depreciation" :value="company.totalDepreciation.currency" />
    <GridItem title="Profit Before Tax (Annual)" :value="company.totalProfitBeforeTax.currency" />
    <GridItem
      title="Reporting Period"
      :value="company.incomes.find((i) => i.incomeSituation === IncomeSituations.Current)?.reportingPeriod"
    />
  </div>
</template>
