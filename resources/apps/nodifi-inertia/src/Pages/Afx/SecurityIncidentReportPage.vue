<script setup lang="ts">
import { Logo, PageContent, PageFooterTerms, Sidebar } from '@/Components/Afx';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { PlainLayout } from '@/Layouts';
import { SecurityIncidentReport } from '@nodifi/features';

defineOptions({ layout: PlainLayout });
</script>

<template>

  <Head title="Security Incident Report" />

  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <PageContent>
        <div class="flex w-full items-center justify-center">
          <div class="flex flex-col">
            <div class="w-full z-10"
              style="max-width: 600px; align-self: 'center'; padding: 70px; padding-top: 45px; padding-bottom: 0; ">
              <Logo logo="asset-finance-exchange-dark" styles="width: 190px;" />
            </div>
            <div class="z-0" style="margin-top: -100px">
              <ReactWrapper :component="SecurityIncidentReport" />
            </div>
          </div>
        </div>
      </PageContent>
      <PageFooterTerms />
    </div>
  </div>
</template>
