<script setup lang="ts">
  import { PageContainer, ReactWrapper, Title } from '@/Components';
  import { ApplicationPages } from '@/Constants';
  import { Head, router } from '@inertiajs/vue3';
  import { TaxInvoiceRequest } from '@nodifi/features';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import { computed } from 'vue';

  const props = defineProps<{
    token: string;
    application: App.Data.Applications.ApplicationData;
  }>();

  const data = computed(() => {
    return { application: props.application.guid };
  });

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
        :component="TaxInvoiceRequest"
        :data="data"
      />
    </div>
  </PageContainer>
</template>
