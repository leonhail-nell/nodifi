<script setup lang="ts">
  import { ReactWrapper } from '@/Components';
  import { type ApplicationLayoutSettingsProvide } from '@/Types';
  import { Head } from '@inertiajs/vue3';
  import { ApplicationFlow } from '@nodifi/features';
  import '@nodifi/features/dist/features.css';
  import { NodifiEnumValuesApplicationType } from '@nodifi/types';
  import { computed, inject, onMounted, onUnmounted } from 'vue';

  const injector = inject<ApplicationLayoutSettingsProvide>('updateApplicationLayoutSettings');

  onMounted(() => {
    injector?.updateApplicationLayoutSettings({
      hideSidebar: true,
      removePadding: true,
    });
  });

  onUnmounted(() => {
    injector?.updateApplicationLayoutSettings({
      hideSidebar: false,
      removePadding: false,
    });
  });

  const props = defineProps<{
    nodifiCloudAccessToken: string;
    applicationType?: string;
  }>();

  const appType = computed(() => {
    switch (props.applicationType) {
      case NodifiEnumValuesApplicationType.CommercialCompany:
      case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
      case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
      case NodifiEnumValuesApplicationType.CommercialPartnership:
        return 'Commercial';
      case NodifiEnumValuesApplicationType.CommercialLending:
        return 'Commercial Lending';
      case NodifiEnumValuesApplicationType.ConsumerIndividual:
      case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
      case NodifiEnumValuesApplicationType.ConsumerJoint:
      case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      case NodifiEnumValuesApplicationType.CommercialSoleTrader:
      default:
        return 'Consumer';
    }
  });
</script>

<template>
  <Head :title="`${appType} Application`" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="ApplicationFlow"
    :router="true"
  />
</template>
