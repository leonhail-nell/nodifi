<script setup lang="ts">
import { PageContainer } from '@/Components';
import { PlainLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';

defineProps<{
  notFound: boolean;
  signed: boolean;
}>();

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Privacy Consent" />

  <PageContainer>
    <PageContent class="h-full">
      <div class="flex h-full w-full grow items-center justify-center">
        <div class="flex w-[400px] items-center justify-center rounded-lg bg-gray-200 p-6">
          <p v-if="notFound">Privacy Consent Not Found.</p>
          <p v-if="signed">Thank you for signing your Privacy Consent.</p>
        </div>
      </div>
    </PageContent>
  </PageContainer>
</template>
