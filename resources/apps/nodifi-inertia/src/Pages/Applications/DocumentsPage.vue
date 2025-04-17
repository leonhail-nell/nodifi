<script setup lang="ts">
  import { ApplicationActions, BoxFiles, PageContainer, Tabs, Title } from '@/Components';
  import { useApplicationTabs } from '@/Composables';
  import { ApplicationPages, DocumentsSubTabs } from '@/Constants';
  import { type ValuesOfDocumentsSubTabs } from '@/Types';
  import { Head } from '@inertiajs/vue3';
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
  ]);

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
