<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { Head } from '@inertiajs/vue3';
  import { BankStatements } from '@nodifi/features';
  import { PlainLayout } from '@/Layouts';

  defineOptions({ layout: PlainLayout });

  defineProps<{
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
  }>();
</script>

<template>
  <Head title="Bank Statements" />

  <ReactWrapper
    :component="BankStatements"
    :data="{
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
    }"
  />
</template>
