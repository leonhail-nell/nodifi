<script setup lang="ts">
import { ApplicationActions, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, EnablementIndividualApplicationType } from '@/Constants';
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { EnablementContainer } from 'nodifi-ui';
import Button from 'primevue/button';

const props = defineProps<{
  token: string;
  application: App.Data.Applications.ApplicationData & {
    people: Array<App.Data.Applications.PersonData>;
  };
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

const handleClick = () => {
  router.visit(route('inertia.applications.amortisation-calculator', props.application.guid));
};
</script>

<template>
  <Head :title="ApplicationPages.LoanCalculator" />

  <PageContainer>
    <Title :page="ApplicationPages.MyApp" :sub-page="application.name">
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <div>
      <ReactWrapper
        :component="EnablementContainer"
        :class="{
          'mb-6 min-h-[26px]': !!application.applicationType
            ? EnablementIndividualApplicationType.includes(application.applicationType)
            : false,
        }"
        :token="token"
        :data="{
          guid: application.guid,
          applicationType: application.applicationType,
        }"
      />
    </div>

    <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

    <div>
      <Button size="small" @click="handleClick">
        <template #default>
          <div class="flex items-center justify-items-center gap-1">
            <PlusIcon class="h-6 w-6" />
            Loan Calculator
          </div>
        </template>
      </Button>
    </div>
  </PageContainer>
</template>
