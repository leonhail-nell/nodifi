<script setup lang="ts">
  import { ApplicationActions, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, EnablementIndividualApplicationType, ExpenseCategory } from '@/Constants';
  import { type KeyOfExpenseCategory } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { IndividualDetails } from '@nodifi/ui';
  import Column from 'primevue/column';
  import ColumnGroup from 'primevue/columngroup';
  import DataTable from 'primevue/datatable';
  import Row from 'primevue/row';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData & {
      expenses: App.Data.Applications.ExpenseData[];
      totalExpenses: App.Data.Applications.TotalExpensesData;
      people: Array<App.Data.Applications.PersonData>;
    };
  }>();

  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);
</script>

<template>
  <Head :title="ApplicationPages.GeneralExpenses" />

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

    <DataTable :value="Object.keys(ExpenseCategory)">
      <Column
        header="General Household Expenses"
        class="w-10/12"
      >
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
            :footer="`Total Monthly General Expenses: ${application.totalExpenses.totalHouseholdExpenses.currency}`"
            :colspan="2"
            class="!text-right"
          />
        </Row>
      </ColumnGroup>
    </DataTable>
  </PageContainer>
</template>
