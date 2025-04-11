<script setup lang="ts">
  import { AddressHistory, CompanyDetails, KeyPeopleTable, PersonDetails, ShareholdersTable } from '@/Components';
  import { isCompany } from '@/Services/util';
  import { NodifiEnumKindsPart } from '@nodifi/types';
  import { toRefs } from 'vue';

  const props = defineProps<{
    application?: App.Data.Applications.ApplicationData & {
      people: App.Data.Applications.PersonData[];
    };
    data: (App.Data.Applications.PersonData & App.Data.Applications.BusinessData) & {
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

  const { application, data } = toRefs(props);
</script>

<template>
  <div>
    <div v-if="isCompany(data.kind?.id)">
      <CompanyDetails
        v-if="application"
        :application="application"
        :company="data"
      />
      <KeyPeopleTable
        v-if="application"
        :people="application.people.filter((person) => person.parentPartKind?.id === NodifiEnumKindsPart.Director)"
      />
      <ShareholdersTable
        v-if="application"
        :people="
          application.people.filter((person) => person.parentPartKind?.id === NodifiEnumKindsPart.BeneficialOwner)
        "
      />
    </div>

    <div v-else>
      <PersonDetails :person="data" />
      <AddressHistory :person="data" />
    </div>
  </div>
</template>
