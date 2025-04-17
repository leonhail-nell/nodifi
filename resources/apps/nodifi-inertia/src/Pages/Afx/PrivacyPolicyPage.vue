<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { PageContent, PageFooterTerms, SideBanner } from '@/Components/Afx';
  import { PlainLayout } from '@/Layouts';
  import { Head } from '@inertiajs/vue3';
  import { AssetFinanceExchange } from '@nodifi/features';

  defineProps<{
    nodifiCloudAccessToken: string;
  }>();

  defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Privacy Policy" />

  <div class="flex h-full overflow-hidden">
    <SideBanner />

    <div class="relative flex h-full grow flex-col p-10">
      <PageContent>
        <ReactWrapper
          :token="nodifiCloudAccessToken"
          :component="AssetFinanceExchange"
          :router="true"
        />
      </PageContent>

      <PageFooterTerms />
    </div>
  </div>
</template>
