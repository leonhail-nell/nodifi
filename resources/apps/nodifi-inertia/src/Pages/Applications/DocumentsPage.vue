<script setup lang="ts">
  import { ApplicationActions, BoxFiles, PageContainer, ReactWrapper, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, DocumentsSubTabs, EnablementIndividualApplicationType } from '@/Constants';
  import { type ValuesOfDocumentsSubTabs } from '@/Types';
  import { Head, router } from '@inertiajs/vue3';
  import { EnumsDocument, type TypeOfEnumsDocument } from '@nodifi/types';
  import { IndividualDetails, ListDocuments } from '@nodifi/ui';
  import { route } from 'momentum-trail';
  import { ref } from 'vue';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData & {
      people: Array<App.Data.Applications.PersonData>;
    };
    boxToken: string;
    boxFolder: string;
    boxReady: boolean;
  }>();

  const selectedDocumentsPageTab = ref<ValuesOfDocumentsSubTabs>(DocumentsSubTabs.Files);
  const documentsPageTabs = [...getTab(DocumentsSubTabs.Files), ...getTab(DocumentsSubTabs.Generate)];
  const { applicationTabs, selectedTab } = useApplicationTabs(props.application);

  const DocumentsSections = new Map([
    [
      DocumentsSubTabs.Files,
      {
        component: BoxFiles,
        props: {
          boxToken: props.boxToken,
          boxFolder: props.boxFolder,
          boxReady: props.boxReady,
          application: props.application,
        },
      },
    ],
    [
      DocumentsSubTabs.Generate,
      {
        component: ReactWrapper,
        props: {
          token: props.token,
          component: ListDocuments,
          data: {
            applicationGuid: props.application.guid,
            onDocumentClick: handleDocumentClick,
          },
        },
      },
    ],
  ]);

  function handleDocumentClick(document: TypeOfEnumsDocument) {
    switch (document) {
      case EnumsDocument.TaxInvoiceRequest:
        router.visit(
          route('inertia.applications.tax-invoice-request', {
            application: props.application.guid,
          })
        );
        break;
      case EnumsDocument.BrokerageAndOriginationFeeInvoice:
        router.visit(
          route('inertia.applications.brokerage-and-origination-invoice', {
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

    <div class="flex justify-start">
      <div class="mt-4 w-full">
        <Tabs
          :tabs="documentsPageTabs"
          :selected="selectedDocumentsPageTab"
        />
        <!-- @vue-expect-error -->
        <component
          :is="DocumentsSections.get(selectedDocumentsPageTab)?.component"
          v-bind="DocumentsSections.get(selectedDocumentsPageTab)?.props"
        />
      </div>
    </div>
  </PageContainer>
</template>
