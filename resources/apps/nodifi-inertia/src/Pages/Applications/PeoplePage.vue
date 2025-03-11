<script setup lang="ts">
  import {
    AddressHistory,
    ApplicationActions,
    EmploymentDetails,
    PageContainer,
    PersonCards,
    PersonDetails,
    ReactWrapper,
    Tabs,
    Title,
  } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, EnablementIndividualApplicationType, PeopleSubTabs } from '@/Constants';
  import { type KeyOfPeopleSubTabs } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { IndividualDetails } from '@nodifi/ui';
  import { ref } from 'vue';

  const props = defineProps<{
    token: string;
    people: Array<
      App.Data.Applications.PersonData & {
        incomes: App.Data.Applications.IncomeData[];
        occupancies: App.Data.Applications.OccupancyData[];
      }
    >;
    application: App.Data.Applications.ApplicationData & {
      people: Array<App.Data.Applications.PersonData>;
    };
  }>();

  const DEFAULT_INDEX = 0;

  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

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
  <Head :title="ApplicationPages.People" />

  <PageContainer>
    <Title
      :page="ApplicationPages.MyApp"
      :sub-page="application.name"
    >
      <template #actions>
        <ApplicationActions
          :application="application"
          :people="people"
        />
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

    <PersonCards
      :people="people"
      :selected="selectedPerson as App.Data.Applications.PersonData"
      @select="(selected) => (selectedPerson = selected as typeof selectedPerson)"
    />

    <div
      v-if="selectedPerson"
      class="mt-6"
    >
      <Tabs
        :tabs="peoplePageTabs"
        :selected="selectedPeoplePageTab"
      />

      <div v-if="selectedPeoplePageTab === PeopleSubTabs.Details">
        <PersonDetails :person="selectedPerson" />
        <AddressHistory :person="selectedPerson" />
      </div>

      <div v-if="selectedPeoplePageTab === PeopleSubTabs.Employment">
        <EmploymentDetails :person="selectedPerson" />
      </div>
    </div>
  </PageContainer>
</template>
