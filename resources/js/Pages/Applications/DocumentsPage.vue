<script setup lang="ts">
import { ApplicationActions, BoxFiles, PageContainer, Tabs, Title } from '@/Components';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages, DocumentsSubTabs } from '@/Constants';
import { EnumsDocument, type TypeOfEnumsDocument, type ValuesOfDocumentsSubTabs } from '@/Types';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { ListDocuments } from 'nodifi-react';
import { ref } from 'vue';

const props = defineProps<{
  token: string;
  application: App.Data.Applications.ApplicationData;
  boxToken: string;
  boxFolder: string;
  boxReady: boolean;
}>();

const selectedDocumentsPageTab = ref<ValuesOfDocumentsSubTabs>(DocumentsSubTabs.Generate);
const documentsPageTabs = [...getTab(DocumentsSubTabs.Files), ...getTab(DocumentsSubTabs.Generate)];
const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

const DocumentsSections = {
  [DocumentsSubTabs.Files]: {
    component: BoxFiles,
    props: {
      boxToken: props.boxToken,
      boxFolder: props.boxFolder,
      boxReady: props.boxReady,
      application: props.application,
    },
  },
  [DocumentsSubTabs.Generate]: {
    component: ReactWrapper,
    props: {
      token: 'token',
      component: ListDocuments,
      componentProps: {
        applicationGuid: props.application.guid,
        onDocumentClick: handleDocumentClick,
      },
    },
  },
};

function handleDocumentClick(document: TypeOfEnumsDocument) {
  switch (document) {
    case EnumsDocument.TaxInvoiceRequest:
      router.visit(
        route('inertia.applications.tax-invoice-request', {
          application: props.application.guid,
        })
      );
      break;
  }
}

function getTab(label: ValuesOfDocumentsSubTabs) {
  return [
    {
      label,
      callback: () => {
        selectedDocumentsPageTab.value = label;
      },
    },
  ];
}
</script>

<template>
  <Head :title="ApplicationPages.Documents" />

  <PageContainer>
    <Title :page="ApplicationPages.MyApp" :sub-page="application.name">
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

    <div class="flex justify-start">
      <div class="mt-4">
        <Tabs :tabs="documentsPageTabs" :selected="selectedDocumentsPageTab" />
        <component
          :is="DocumentsSections[selectedDocumentsPageTab].component as unknown"
          v-bind="DocumentsSections[selectedDocumentsPageTab].props"
        />
      </div>
    </div>
  </PageContainer>
</template>
