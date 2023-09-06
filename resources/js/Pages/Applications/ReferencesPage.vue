<script setup lang="ts">
import { ApplicationActions, ColumnItem, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages } from '@/Constants';
import { Head } from '@inertiajs/vue3';
import Chip from 'primevue/chip';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData & {
    references: App.Data.Applications.ReferenceData[];
  };
}>();

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);
</script>

<template>
  <div>
    <Head :title="ApplicationPages.References" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="My App" :sub-page="application.name">
        <template #actions>
          <ApplicationActions :guid="application.guid" />
        </template>
      </Title>

      <div class="col-span-12 mb-8 flex flex-col rounded-md bg-white p-6 pb-12 drop-shadow-md">
        <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

        <div class="col-span-4 mt-6">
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
                <ColumnItem :value="data.phone" class="text-right" />
                <ColumnItem :value="data.email" class="text-right" />
              </template>
            </Column>
          </DataTable>
        </div>
      </div>
    </div>
  </div>
</template>
