<script setup lang="ts">
  import {
    ApplicationActions,
    AssetsTable,
    EmploymentDetails,
    ExpensesTable,
    FinancialDetails,
    PageContainer,
    ReactWrapper,
    RoleCard,
    RoleDetails,
    Tabs,
    Title,
  } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationInertia, ApplicationPages, EnablementIndividualApplicationType, RolesSubTabs } from '@/Constants';
  import { isCompany } from '@/Services/util';
  import { type ValuesOfRolesSubTabs } from '@/Types';
  import { ChevronLeftIcon } from '@heroicons/vue/24/solid';
  import { Head, router } from '@inertiajs/vue3';
  import { route } from 'momentum-trail';
  import { IndividualDetails } from '@nodifi/ui';
  import OrganizationChart from 'primevue/organizationchart';
  import { computed, ref, toRefs } from 'vue';
  import { type ApplicationData } from './AssetsPage.vue';

  const props = defineProps<{
    token: string;
    application: ApplicationData & {
      loan: App.Data.Applications.LoanData;
      roles: App.Data.Applications.RoleData;
      people: App.Data.Applications.PersonData[];
      assets: App.Data.Applications.AssetData[];
      liabilities: App.Data.Applications.LiabilityData[];
      expenses: App.Data.Applications.ExpenseData[];
    };
    selected: (App.Data.Applications.PersonData & App.Data.Applications.BusinessData) & {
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

  const { application, selected } = toRefs(props);
  const { applicationTabs, selectedTab } = useApplicationTabs(application.value);

  const selectedRolePageTab = ref<ValuesOfRolesSubTabs>(RolesSubTabs.Details);
  const isCompanyType = computed(() => isCompany(selected?.value?.kind?.id));

  const rolesPageTabs = [
    ...getTab(RolesSubTabs.Details),
    ...(isCompanyType.value ? getTab(RolesSubTabs.Financals) : []),
    ...(!isCompanyType.value ? getTab(RolesSubTabs.Employment) : []),
    ...(!isCompanyType.value ? getTab(RolesSubTabs.GeneralExpenses) : []),
    ...getTab(RolesSubTabs.AssetsLiabilities),
  ];

  const RoleSections = {
    [RolesSubTabs.Details]: {
      component: RoleDetails,
      props: {
        application: application.value,
        data: selected.value,
      },
    },
    [RolesSubTabs.Financals]: {
      component: FinancialDetails,
      props: {
        company: selected.value,
      },
    },
    [RolesSubTabs.Employment]: {
      component: EmploymentDetails,
      props: {
        person: selected.value,
      },
    },
    [RolesSubTabs.AssetsLiabilities]: {
      component: AssetsTable,
      props: {
        person: selected.value,
      },
    },
    [RolesSubTabs.GeneralExpenses]: {
      component: ExpensesTable,
      props: {
        person: selected.value,
      },
    },
  } as const;

  function getTab(label: ValuesOfRolesSubTabs) {
    return [
      {
        label: label,
        callback: () => {
          selectedRolePageTab.value = label;
        },
      },
    ];
  }

  function handleBack() {
    return router.get(route(ApplicationInertia.Roles, application.value.guid));
  }
</script>

<template>
  <Head :title="ApplicationPages.Roles" />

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

  <PageContainer>
    <Tabs
      :tabs="applicationTabs"
      :selected="selectedTab.label"
    />

    <OrganizationChart
      v-if="!selected"
      :value="application.roles"
      :pt="{ node: { class: '!border-none !p-0 min-w-52' } }"
    >
      <template #default="item">
        <RoleCard
          :role="item.node"
          @select="
            (selected) =>
              router.get(route(ApplicationInertia.Roles, application.guid), { selected }, { only: ['selected'] })
          "
        />
      </template>
    </OrganizationChart>

    <div v-if="selected">
      <div class="flex justify-start">
        <div
          class="flex cursor-pointer items-center rounded-md rounded-r-none bg-gray-200 p-4"
          @click="handleBack"
        >
          <component
            :is="ChevronLeftIcon"
            class="h-6 w-6"
          />
        </div>
        <RoleCard :role="selected.details" />
      </div>
      <div class="mt-4">
        <Tabs
          :tabs="rolesPageTabs"
          :selected="selectedRolePageTab"
        />
        <component
          :is="RoleSections[selectedRolePageTab].component"
          v-bind="RoleSections[selectedRolePageTab].props"
        />
      </div>
    </div>
  </PageContainer>
</template>
