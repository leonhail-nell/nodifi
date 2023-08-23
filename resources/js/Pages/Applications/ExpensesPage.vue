<script setup lang="ts">
import { Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, ExpenseCategory } from '@/Constants';
import { type KeyOfExpenseCategory } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import ColumnGroup from 'primevue/columngroup';
import DataTable from 'primevue/datatable';
import Row from 'primevue/row';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData & {
    expenses: App.Data.Applications.ExpenseData[];
    totalExpenses: App.Data.Applications.TotalExpensesData;
  };
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application.guid);
</script>

<template>
  <div>
    <Head :title="ApplicationPages.GeneralExpenses" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <Button class="!mx-1" label="Invite" @click="() => ''" />
          <Button class="!mx-1" label="View" @click="() => ''" />
          <Button class="!mx-1" label="Edit" @click="() => ''" />
          <Button class="!mx-1" label="Submit" @click="() => ''" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <div class="col-span-4 mt-6">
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
                  {{ application.totalExpenses?.[data as keyof App.Data.Applications.TotalExpensesData].currency }}
                </p>
              </template>
            </Column>
            <ColumnGroup type="footer">
              <Row>
                <Column
                  :footer="`Total Monthly General Expenses: ${application.totalMonthlyExpenses.currency}`"
                  :colspan="2"
                  class="!text-right"
                />
              </Row>
            </ColumnGroup>
          </DataTable>
        </div>
      </div>
    </div>
  </div>
</template>
