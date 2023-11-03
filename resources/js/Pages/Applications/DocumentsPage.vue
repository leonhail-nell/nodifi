<script setup lang="ts">
import { ApplicationActions, PageContainer, Tabs, Title } from '@/Components';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages } from '@/Constants';
import { EnumsDocument, type TypeOfEnumsDocument } from '@/Types';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { ListDocuments } from 'nodifi-react';

const props = defineProps<{
  token: string;
  application: App.Data.Applications.ApplicationData;
}>();

const handleDocumentClick = (document: TypeOfEnumsDocument) => {
  switch (document) {
    case EnumsDocument.TaxInvoiceRequest:
      router.visit(
        route('inertia.applications.tax-invoice-request', {
          application: props.application.guid,
        })
      );
      break;
  }
};

const { applicationTabs, selectedTab } = useApplicationTabs(props.application);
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

    <ReactWrapper
      class="-mt-4"
      :token="token"
      :component="ListDocuments"
      :component-props="{ applicationGuid: application.guid, onDocumentClick: handleDocumentClick }"
    />
  </PageContainer>
</template>
