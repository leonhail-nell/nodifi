<script setup lang="ts">
  import { Logo, PageContent, PageFooterTerms, SideBanner } from '@/Components/Afx';
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { PlainLayout } from '@/Layouts';
  import { DataRequest } from '@nodifi/features';

  defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Data Request Form" />

  <div class="flex h-full overflow-hidden">
    <SideBanner />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <PageContent>
        <div class="flex w-full items-center justify-center p-10">
          <div class="flex flex-col">
            <div class="h-190 w-190 z-10 p-8">
              <Logo logo="asset-finance-exchange-dark" />
            </div>
            <div
              class="z-0"
              style="margin-top: -100px"
            >
              <ReactWrapper :component="DataRequest" />
            </div>
          </div>
        </div>
      </PageContent>
      <PageFooterTerms />
    </div>
  </div>
</template>
