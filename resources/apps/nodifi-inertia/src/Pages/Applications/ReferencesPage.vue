<script setup lang="ts">
  import { ApplicationActions, ColumnItem, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, EnablementIndividualApplicationType } from '@/Constants';
  import { Head } from '@inertiajs/vue3';
  import { IndividualDetails } from '@nodifi/ui';
  import Chip from 'primevue/chip';
  import Column from 'primevue/column';
  import DataTable from 'primevue/datatable';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData & {
      references: App.Data.Applications.ReferenceData[];
      people: Array<App.Data.Applications.PersonData>;
    };
  }>();

  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);
</script>

<template>
  <Head :title="ApplicationPages.References" />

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

    <DataTable :value="application.references">
      <template #empty>
        <div class="flex justify-center">
          <Chip label="No references found" />
        </div>
      </template>

      <Column header="Relationship">
        <template #body="{ data }">
          <ColumnItem :value="data.relationship" />
        </template>
      </Column>
      <Column header="Name">
        <template #body="{ data }">
          <div class="flex flex-col">
            <ColumnItem :value="data.name" />
            <ColumnItem :value="data.businessName" />
          </div>
        </template>
      </Column>
      <Column header="Address">
        <template #body="{ data }">
          <ColumnItem :value="data.address" />
        </template>
      </Column>
      <Column
        header="Contact"
        class="!text-right"
        :pt="{
          headerContent: { class: 'justify-end' },
        }"
      >
        <template #body="{ data }">
          <ColumnItem
            :value="data.phone"
            class="text-right"
          />
          <ColumnItem
            :value="data.email"
            class="text-right"
          />
        </template>
      </Column>
    </DataTable>
  </PageContainer>
</template>
