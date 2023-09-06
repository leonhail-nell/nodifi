<script setup lang="ts">
import { ApplicationActions, AssetsTable, PersonCards, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages } from '@/Constants';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

export type PersonData = App.Data.Applications.PersonData & {
  assets: App.Data.Applications.AssetData[];
  liabilities: App.Data.Applications.LiabilityData[];
  expenses: App.Data.Applications.ExpenseData[];
};

export type PeopleData = PersonData[];

export type ApplicationData = App.Data.Applications.ApplicationData & {
  assets: App.Data.Applications.AssetData[];
  liabilities: App.Data.Applications.LiabilityData[];
  expenses: App.Data.Applications.ExpenseData[];
};

const props = defineProps<{
  people: PeopleData;
  application: ApplicationData;
}>();

const DEFAULT_INDEX = 0;

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

const selectedPerson = ref(props.people.length > 1 ? props.application : (props.people[DEFAULT_INDEX] as PersonData));
</script>

<template>
  <div>
    <Head :title="ApplicationPages.AssetsLiabilities" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions :guid="application.guid" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <PersonCards
          :people="people"
          :application="application"
          :selected="selectedPerson as typeof selectedPerson"
          @select="selected => (selectedPerson = selected as typeof selectedPerson)"
          grouped
        />

        <div class="col-span-4 mt-6">
          <AssetsTable :person="selectedPerson" />
        </div>
      </div>
    </div>
  </div>
</template>
