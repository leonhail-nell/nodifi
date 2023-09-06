<script setup lang="ts">
import {
  AddressHistory,
  ApplicationActions,
  AssetsTable,
  CompanyDetails,
  EmploymentDetails,
  ExpensesTable,
  FinancialDetails,
  KeyPeopleTable,
  PersonDetails,
  RoleCard,
  ShareholdersTable,
  Tabs,
  Title,
} from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationInertia, ApplicationPages } from '@/Constants';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPart, type TypeOfNodifiEnumKindsBusiness } from '@/Types';
import { ChevronLeftIcon } from '@heroicons/vue/24/solid';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import OrganizationChart from 'primevue/organizationchart';
import { computed, onMounted, ref, toRefs } from 'vue';
import { type ApplicationData } from './AssetsPage.vue';

const props = defineProps<{
  application: ApplicationData & {
    loan: App.Data.Applications.LoanData;
    roles: App.Data.Applications.RoleData;
    people: App.Data.Applications.PersonData[];
    assets: App.Data.Applications.AssetData[];
    liabilities: App.Data.Applications.LiabilityData[];
    expenses: App.Data.Applications.ExpenseData[];
  };
  selected?: (App.Data.Applications.PersonData & App.Data.Applications.BusinessData) & {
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

const selectedRole = ref(selected?.value);

const isCompany = computed(() =>
  [NodifiEnumKindsBusiness.Company, NodifiEnumKindsBusiness.Partnership, NodifiEnumKindsBusiness.Trust].includes(
    selectedRole?.value?.kind?.id as Exclude<TypeOfNodifiEnumKindsBusiness, '5-1'>
  )
);

const handleBack = () => router.get(route(ApplicationInertia.Roles, application.value.guid));

onMounted(() => (selectedRole.value = selected?.value));

const RolesSubTabs = {
  Details: 'Details',
  Financals: 'Financials',
  Employment: 'Employment',
  AssetsLiabilities: 'Assets & Liabilities',
  GeneralExpenses: 'General Expenses',
} as const;

const selectedRolePageTab = ref<string>(RolesSubTabs.Details);

const rolesPageTabs = [
  {
    label: RolesSubTabs.Details,
    callback: () => {
      selectedRolePageTab.value = RolesSubTabs.Details;
    },
  },
  ...(isCompany.value
    ? [
        {
          label: RolesSubTabs.Financals,
          callback: () => {
            selectedRolePageTab.value = RolesSubTabs.Financals;
          },
        },
      ]
    : []),
  ...(!isCompany.value
    ? [
        {
          label: RolesSubTabs.Employment,
          callback: () => {
            selectedRolePageTab.value = RolesSubTabs.Employment;
          },
        },
      ]
    : []),
  {
    label: RolesSubTabs.AssetsLiabilities,
    callback: () => {
      selectedRolePageTab.value = RolesSubTabs.AssetsLiabilities;
    },
  },
  ...(!isCompany.value
    ? [
        {
          label: RolesSubTabs.GeneralExpenses,
          callback: () => {
            selectedRolePageTab.value = RolesSubTabs.GeneralExpenses;
          },
        },
      ]
    : []),
];
</script>

<template>
  <div>
    <Head :title="ApplicationPages.Roles" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions :guid="application.guid" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <OrganizationChart
          v-if="!selectedRole"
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

        <div v-if="selectedRole">
          <div class="flex justify-start">
            <div class="flex cursor-pointer items-center rounded-md rounded-r-none bg-gray-200 p-4" @click="handleBack">
              <component :is="ChevronLeftIcon" class="h-6 w-6" />
            </div>
            <RoleCard :role="selectedRole.details" />
          </div>

          <div class="mt-4">
            <Tabs :tabs="rolesPageTabs" :selected="selectedRolePageTab" />

            <div v-if="selectedRolePageTab === RolesSubTabs.Details">
              <div v-if="isCompany">
                <CompanyDetails :application="application" :company="selectedRole" />
                <KeyPeopleTable
                  :people="
                    application.people.filter((person) => person.parentPartKind?.id === NodifiEnumKindsPart.Director)
                  "
                />
                <ShareholdersTable
                  :people="
                    application.people.filter(
                      (person) => person.parentPartKind?.id === NodifiEnumKindsPart.BeneficialOwner
                    )
                  "
                />
              </div>

              <div v-else>
                <PersonDetails :person="selectedRole" />
                <AddressHistory :person="selectedRole" />
              </div>
            </div>

            <div v-if="selectedRolePageTab === RolesSubTabs.Employment">
              <EmploymentDetails :person="selectedRole" />
            </div>

            <div v-if="selectedRolePageTab === RolesSubTabs.Financals">
              <FinancialDetails :company="selectedRole" />
            </div>

            <div v-if="selectedRolePageTab === RolesSubTabs.AssetsLiabilities">
              <AssetsTable :person="selectedRole" />
            </div>

            <div v-if="selectedRolePageTab === RolesSubTabs.GeneralExpenses">
              <ExpensesTable :person="selectedRole" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
