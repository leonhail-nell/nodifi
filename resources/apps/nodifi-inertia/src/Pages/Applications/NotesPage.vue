<script setup lang="ts">
import { ApplicationActions, PageContainer, Tabs, Title } from '@/Components';
import { useApplicationTabs } from '@/Composables';
import { ApplicationPages } from '@/Constants';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Editor from 'primevue/editor';
import { ref, toRefs } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData & {
    people: Array<App.Data.Applications.PersonData>;
  };
}>();

const { application } = toRefs(props);
const { applicationTabs, selectedTab } = useApplicationTabs(application.value);

const text = ref(application.value.notes || '');

function handleSave() {
  router.put(route('inertia.applications.notes.update', application.value.guid), { notes: text.value });
}
</script>

<template>
  <div>
    <Head :title="ApplicationPages.Notes" />

    <Title :page="ApplicationPages.MyApp" :sub-page="application.name">
      <template #actions>
        <ApplicationActions :application="application" />
      </template>
    </Title>

    <PageContainer>
      <Tabs :tabs="applicationTabs" :selected="selectedTab.label" />

      <div id="applicationNotes" class="flex flex-col">
        <Editor v-model="text" editor-style="min-height: 320px; max-height: 700px; overflow: auto" class="mb-16 grow" />
        <div class="flex w-full justify-end">
          <Button label="Save" @click="handleSave" />
        </div>
      </div>
    </PageContainer>
  </div>
</template>
