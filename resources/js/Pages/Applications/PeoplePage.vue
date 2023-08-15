<script setup lang="ts">
import { AddressHistory, EmploymentDetails, PersonDetails, Tabs, Title } from '@/Components';
import { ApplicationTabs, PeopleSubTabs } from '@/Constants';
import type { PeopleSubTabsType } from '@/Types';
import {
  BriefcaseIcon,
  IdentificationIcon,
  InboxIcon,
  ShoppingCartIcon,
  Squares2X2Icon,
  UserIcon,
  WalletIcon,
} from '@heroicons/vue/24/outline';
import { Head } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Badge from 'primevue/badge';
import Button from 'primevue/button';
import Card from 'primevue/card';
import { ref } from 'vue';

const props = defineProps<{
  people: Array<App.Data.Applications.PersonData>;
  application: App.Data.Applications.ApplicationData;
}>();

const DEFAULT_INDEX = 0;

const selectedTab = ref<PeopleSubTabsType>(PeopleSubTabs.Details);

const tabs = ref([
  {
    icon: UserIcon,
    label: ApplicationTabs.People,
    route: route('inertia.applications.people', props.application.guid),
  },
  { icon: BriefcaseIcon, label: ApplicationTabs.AssetsLiabilities, route: '' },
  { icon: ShoppingCartIcon, label: ApplicationTabs.GeneralExpenses, route: '' },
  { icon: WalletIcon, label: ApplicationTabs.Purchases, route: '' },
  { icon: IdentificationIcon, label: ApplicationTabs.References, route: '' },
  { icon: Squares2X2Icon, label: ApplicationTabs.Servicing, route: '' },
  { icon: InboxIcon, label: ApplicationTabs.LoanDetails, route: '' },
]);

const subTabs = [
  {
    label: PeopleSubTabs.Details,
    callback: () => {
      selectedTab.value = PeopleSubTabs.Details;
    },
  },
  {
    label: PeopleSubTabs.Employment,
    callback: () => {
      selectedTab.value = PeopleSubTabs.Employment;
    },
  },
];

const selectedPerson = ref(props.people[DEFAULT_INDEX]);
</script>

<template>
  <div>
    <Head title="People" />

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
        <Tabs :tabs="tabs" :selected="ApplicationTabs.People" />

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
                  <p v-if="person.otherNumber" class="mt-2 text-lg text-gray-500">{{ person.otherNumber }}</p>
                </div>
                <div class="flex-2 text-lg text-gray-500">
                  {{ person.email }}
                </div>
              </div>
            </template>
          </Card>
        </div>

        <div v-if="selectedPerson" class="col-span-4 mt-6">
          <Tabs :tabs="subTabs" :selected="selectedTab" />

          <div v-if="selectedTab === PeopleSubTabs.Details">
            <PersonDetails :person="selectedPerson" />
            <AddressHistory :person="selectedPerson" />
          </div>

          <div v-if="selectedTab === PeopleSubTabs.Employment">
            <EmploymentDetails :person="selectedPerson" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
