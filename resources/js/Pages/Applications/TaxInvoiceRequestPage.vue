<script setup lang="ts">
import { PageContainer, Title } from '@/Components';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { ApplicationPages } from '@/Constants';
import { Head, router } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import { TaxInvoiceRequest } from 'nodifi-react';
import Button from 'primevue/button';

const props = defineProps<{
  token: string;
  application: App.Data.Applications.ApplicationData;
}>();

function handleBack() {
  router.visit(
    route('inertia.applications.documents', {
      application: props.application.guid,
    })
  );
}
</script>

<template>
  <Head :title="ApplicationPages.Documents" />

  <PageContainer>
    <Title :page="ApplicationPages.MyApp" :sub-page="application.name">
      <template #actions>
        <Button @click="() => handleBack()" icon-pos="left" label="Back" />
      </template>
    </Title>

    <div class="pb-6">
      <ReactWrapper
        :token="token"
        :component="TaxInvoiceRequest"
        :component-props="{
          applicationGuid: application.guid,
        }"
      />
    </div>
  </PageContainer>
</template>
