<script setup lang="ts">
  import { ApplicationActions, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, EnablementIndividualApplicationType, ExpenseCategories, ExpenseItems } from '@/Constants';
  import type { TypeOfExpenseCategories } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { IndividualDetails } from '@nodifi/ui';
  import Column from 'primevue/column';
  import ColumnGroup from 'primevue/columngroup';
  import DataTable from 'primevue/datatable';
  import Row from 'primevue/row';
  import { computed, ref } from 'vue';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData & {
      expenses: App.Data.Applications.ExpenseData[];
      totalExpenses: App.Data.Applications.TotalExpensesData;
      loan: App.Data.Applications.LoanData;
      people: Array<App.Data.Applications.PersonData>;
    };
    people: Array<
      App.Data.Applications.PersonData & {
        incomes: App.Data.Applications.IncomeData[];
        occupancies: App.Data.Applications.OccupancyData[];
      }
    >;
  }>();

  const expandedRows = ref([]);

  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

  const expenseMap = computed(() => ({
    [ExpenseCategories.GeneralExpenses]: generalExpenses.value,
    [ExpenseCategories.FinancialExpenses]: financialExpenses.value,
  }));

  const expenseParentTable = computed(() => [
    {
      title: ExpenseCategories.GeneralExpenses,
      value: props.application.totalExpenses.totalHouseholdExpenses.currency,
    },
    {
      title: ExpenseCategories.FinancialExpenses,
      value: props.application.totalExpenses.totalFinancialExpenses.currency,
    },
  ]);

  const financialExpenses = computed(() => [
    {
      title: ExpenseItems.PropertyLoans,
      value: props.application.totalExpenses.propertyLoans.currency,
    },
    {
      title: ExpenseItems.AssetLoans,
      value: props.application.totalExpenses.assetLoans.currency,
    },
    {
      title: ExpenseItems.UnsecuredLoans,
      value: props.application.totalExpenses.unsecuredLoans.currency,
    },
    {
      title: ExpenseItems.CardsAndCredit,
      value: props.application.totalExpenses.cardsAndCredit.currency,
    },
    {
      title: ExpenseItems.OtherLoans,
      value: props.application.totalExpenses.otherLoans.currency,
    },
  ]);

  const generalExpenses = computed(() => [
    {
      title: ExpenseItems.RentAndBoard,
      value: props.application.totalExpenses.rentAndBoard.currency,
    },
    {
      title: ExpenseItems.Living,
      value: props.application.totalExpenses.totalLivingExpenses.currency,
    },
  ]);
</script>

<template>
  <Head :title="ApplicationPages.Servicing" />

  <PageContainer>
    <Title
      :page="ApplicationPages.MyApp"
      :sub-page="application.name"
    >
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <ReactWrapper
      :component="IndividualDetails"
      :class="{
        'mb-6 table min-h-10': !!application.applicationType
          ? EnablementIndividualApplicationType.includes(application.applicationType)
          : false,
      }"
      :token="token"
      :full-page="false"
      :data="{
        application: application.guid,
        applicantType: application.applicantType,
      }"
    />

    <Tabs
      :tabs="applicationTabs"
      :selected="selectedTab.label"
    />

    <div class="grid grid-cols-12 gap-5">
      <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
        <p class="text-xl font-bold text-primary-500">Total Monthly Income</p>
        <p class="text-2xl font-bold">{{ application.totalMonthlyIncome.currency }}</p>
      </div>
      <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
        <p class="text-xl font-bold text-primary-500">Total Monthly Expenses</p>
        <p class="text-2xl font-bold">{{ application.totalMonthlyExpenses.currency }}</p>
      </div>
      <div class="col-span-12 rounded-md border border-gray-200 py-8 text-center md:col-span-4">
        <p class="text-xl font-bold text-primary-500">Surplus</p>
        <p class="text-2xl font-bold">{{ application.totalMonthlySurplus.currency }}</p>
      </div>
    </div>

    <div class="mt-10">
      <p class="text-2xl font-bold">Monthly Income</p>

      <div class="mt-4">
        <DataTable :value="people">
          <Column
            header="Applicant"
            field="fullname"
            class="w-2/4"
          />
          <Column
            header="Primary Income"
            class="!text-right"
            :pt="{
              headerContent: { class: 'justify-end' },
            }"
          >
            <template #body="{ data }">
              <p>
                {{ data.totalIncomes.totalPrimaryIncome.currency }}
              </p>
            </template>
          </Column>
          <Column
            header="Secondary Income"
            class="!text-right"
            :pt="{ headerContent: { class: 'justify-end' } }"
          >
            <template #body="{ data }">
              <p>
                {{ data.totalIncomes.totalSecondaryIncome.currency }}
              </p>
            </template>
          </Column>
          <Column
            header="Total"
            class="!text-right"
            :pt="{ headerContent: { class: 'justify-end' } }"
          >
            <template #body="{ data }">
              <p>
                {{ data.totalIncomes.totalIncome.currency }}
              </p>
            </template>
          </Column>
          <ColumnGroup type="footer">
            <Row>
              <Column
                :footer="`Total Monthly Income: ${application.totalMonthlyIncome.currency}`"
                :colspan="4"
                class="!text-right"
              />
            </Row>
          </ColumnGroup>
        </DataTable>
      </div>
    </div>
    <div class="mt-10">
      <p class="text-2xl font-bold">Monthly Expenses</p>

      <div class="mt-4">
        <DataTable
          v-model:expanded-rows="expandedRows"
          :value="expenseParentTable"
        >
          <Column
            expander
            class="w-5"
          />
          <Column
            header="Type"
            field="title"
          />
          <Column
            header="Monthly Amount"
            field="value"
            class="!text-right"
            :pt="{ headerContent: { class: 'justify-end' } }"
          />
          <ColumnGroup type="footer">
            <Row>
              <Column
                :footer="`Total Monthly Expenses: ${application.totalExpenses.totalMonthlyExpense.currency}`"
                :colspan="4"
                class="!text-right"
              />
            </Row>
          </ColumnGroup>
          <template #expansion="item">
            <DataTable
              :value="expenseMap[item.data.title as TypeOfExpenseCategories]"
              key="title"
            >
              <Column class="w-12" />
              <Column
                header="Details"
                field="title"
              />
              <Column
                header="Total"
                field="value"
                class="!text-right"
                :pt="{ headerContent: { class: 'justify-end' } }"
              />
            </DataTable>
          </template>
        </DataTable>
      </div>
    </div>
  </PageContainer>
</template>
