<script setup lang="ts">
  import { ApplicationActions, AssetsTable, PageContainer, PersonCards, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, EnablementIndividualApplicationType } from '@/Constants';
  import { Head } from '@inertiajs/vue3';
  import { IndividualDetails } from '@nodifi/ui';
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
    people: Array<App.Data.Applications.PersonData>;
  };

  const props = defineProps<{
    token: string;
    people: PeopleData;
    application: ApplicationData;
  }>();

  const DEFAULT_INDEX = 0;

  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

  const selectedPerson = ref(props.people.length > 1 ? props.application : (props.people[DEFAULT_INDEX] as PersonData));
</script>

<template>
  <Head :title="ApplicationPages.AssetsLiabilities" />

  <PageContainer>
    <Title
      :page="ApplicationPages.MyApp"
      :sub-page="application.name"
    >
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <div>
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
    </div>

    <Tabs
      :tabs="applicationTabs"
      :selected="selectedTab.label"
    />

    <PersonCards
      :people="people"
      :application="application"
      :selected="selectedPerson as typeof selectedPerson"
      @select="(selected) => (selectedPerson = selected as typeof selectedPerson)"
      grouped
    />

    <div class="mt-6">
      <AssetsTable :person="selectedPerson" />
    </div>
  </PageContainer>
</template>
