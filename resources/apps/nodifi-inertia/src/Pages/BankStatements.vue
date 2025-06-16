<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { BankStatements } from '@nodifi/features';
  import { PlainLayout } from '@/Layouts';

  defineOptions({ layout: PlainLayout });

  defineProps<{
    multibankIframeUrl: string,
    centrelinkIframeUrl: string,
    individuals: string[];
    businesses: string[];
    brandColour: string,
    brandLogo: string,
    brokerName: string,
    brokerEmail: string,
    brokerPhone: string,
    groupName: string,
    groupEmail: string,
    groupPhone: string,
    groupAddress: string,
    isInvalid: boolean,
    isComplete: boolean,
  }>();
</script>

<template>
  <Head title="Bank Statements" />

  <ReactWrapper
    :component="BankStatements"
    :data="{
      multibankIframeUrl,
      centrelinkIframeUrl,
      individuals,
      businesses,
      brandColour,
      brandLogo,
      brokerName,
      brokerEmail,
      brokerPhone,
      groupName,
      groupEmail,
      groupPhone,
      groupAddress,
      isInvalid,
      isComplete,
    }"
  />
</template>
