<script setup lang="ts">
  import { PageContainer, Title } from '@/Components';
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { ApplicationPages } from '@/Constants';
  import { Head, router } from '@inertiajs/vue3';
  import { BrokerageAndOriginationFeeInvoice } from '@nodifi/features';
  import { route } from 'momentum-trail';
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

  const handleClickDownload = (payload: any) => {
    window.location.href = routeFromPayload('download', payload);
  };

  const handleClickPreview = (payload: any) => {
    window.open(routeFromPayload('preview', payload))?.focus();
  };

  const routeFromPayload = (downloadType: 'preview' | 'download', payload: any): string => {
    return route(`inertia.brokerage-and-origination-invoice.${downloadType}`, {
      applicationGuid: props.application.guid,
      ...payload,
    });
  };
</script>

<template>
  <Head :title="ApplicationPages.Documents" />

  <PageContainer>
    <Title
      :page="ApplicationPages.MyApp"
      :sub-page="application.name"
    >
      <template #actions>
        <Button
          @click="() => handleBack()"
          icon-pos="left"
          label="Back"
        />
      </template>
    </Title>

    <div class="pb-6">
      <ReactWrapper
        :token="token"
        :component="BrokerageAndOriginationFeeInvoice"
        :data="{
          application: application.guid,
          onClickDownload: handleClickDownload,
          onClickPreview: handleClickPreview,
        }"
      />
    </div>
  </PageContainer>
</template>
