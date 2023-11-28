<script setup lang="ts">
import { Title } from '@/Components';
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { ServiceabilityCalculatorFormWrapper } from 'nodifi-react';

defineProps<{
  token: string;
}>();
</script>

<template>
  <div class="relative">
    <div class="mt-6 w-full gap-6">
      <Title page="Tools" sub-page="Consumer Servicing Calculator" />
      <ReactWrapper :token="token" :component="ServiceabilityCalculatorFormWrapper" />
    </div>
  </div>
</template>
