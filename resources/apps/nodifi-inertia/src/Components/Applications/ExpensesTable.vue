<script setup lang="ts">
import { ExpenseCategory } from '@/Constants';
import { type KeyOfExpenseCategory } from '@/Types';
import Column from 'primevue/column';
import ColumnGroup from 'primevue/columngroup';
import DataTable from 'primevue/datatable';
import Row from 'primevue/row';

defineProps<{
  person: (App.Data.Applications.PersonData & App.Data.Applications.BusinessData) & {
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
  <DataTable :value="Object.keys(ExpenseCategory)">
    <Column header="General Household Expenses" class="w-10/12">
      <template #body="{ data }">
        <p>{{ ExpenseCategory[data as KeyOfExpenseCategory] }}</p>
      </template>
    </Column>
    <Column
      header="Monthly Expense"
      class="!text-right"
      :pt="{
        headerContent: { class: 'justify-end' },
      }"
    >
      <template #body="{ data }">
        <p>
          {{ person.totalExpenses[data as keyof App.Data.Applications.TotalExpensesData].currency }}
        </p>
      </template>
    </Column>
    <ColumnGroup type="footer">
      <Row>
        <Column
          :footer="`Total Monthly General Expenses: ${person.totalExpenses.totalHouseholdExpenses.currency}`"
          :colspan="2"
          class="!text-right"
        />
      </Row>
    </ColumnGroup>
  </DataTable>
</template>
