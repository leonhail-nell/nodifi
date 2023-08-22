<script setup lang="ts">
import { AddressHistory, EmploymentDetails, PersonDetails, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, PeopleSubTabs } from '@/Constants';
import { type KeyOfPeopleSubTabs } from '@/Types';
import { Head } from '@inertiajs/vue3';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import Card from 'primevue/card';
import { ref } from 'vue';

const props = defineProps<{
  people: Array<
    App.Data.Applications.PersonData & {
      incomes: App.Data.Applications.IncomeData[];
      occupancies: App.Data.Applications.OccupancyData[];
    }
  >;
  application: App.Data.Applications.ApplicationData;
}>();

const DEFAULT_INDEX = 0;

const { applicationTabs, selectedTab } = useApplicationTabs(props.application.guid);

const selectedPeoplePageTab = ref<KeyOfPeopleSubTabs>(PeopleSubTabs.Details);

const peoplePageTabs = [
  {
    label: PeopleSubTabs.Details,
    callback: () => {
      selectedPeoplePageTab.value = PeopleSubTabs.Details;
    },
  },
  {
    label: PeopleSubTabs.Employment,
    callback: () => {
      selectedPeoplePageTab.value = PeopleSubTabs.Employment;
    },
  },
];

const selectedPerson = ref(props.people[DEFAULT_INDEX]);
</script>

<template>
  <div>
    <Head :title="ApplicationPages.People" />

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

        <div class="col-span-12 grid grid-cols-6 gap-6 md:grid-cols-12">
          <Card
            v-for="person in people"
            :key="person.id"
            class="col-span-6 transition-all hover:cursor-pointer hover:drop-shadow-md"
            @click="selectedPerson = person"
          >
            <template #title>
              <div class="flex flex-row items-center justify-between">
                <div class="text-xl font-medium text-gray-900">
                  {{ person.fullname }}
                </div>
                <Badge v-if="person.parentPartKind" :value="person.parentPartKind?.name"></Badge>
              </div>
            </template>
            <template #content>
              <div class="flex flex-row justify-between">
                <div class="flex flex-col">
                  <p class="text-lg text-gray-500">{{ person.mobileNumber }}</p>
                  <p v-if="person.otherNumber" class="mt-2 text-lg text-gray-500">
                    {{ person.otherNumber }}
                  </p>
                </div>
                <div class="flex-2 text-lg text-gray-500">
                  {{ person.email }}
                </div>
              </div>
            </template>
          </Card>
        </div>

        <div v-if="selectedPerson" class="col-span-4 mt-6">
          <Tabs :tabs="peoplePageTabs" :selected="selectedPeoplePageTab" />

          <div v-if="selectedPeoplePageTab === PeopleSubTabs.Details">
            <PersonDetails :person="selectedPerson" />
            <AddressHistory :person="selectedPerson" />
          </div>

          <div v-if="selectedPeoplePageTab === PeopleSubTabs.Employment">
            <EmploymentDetails :person="selectedPerson" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
