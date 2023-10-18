<script setup lang="ts">
import InputNumber from 'primevue/inputnumber';

defineProps<{
  netMonthlyTotalIncomePrimaryApplicant: number | null;
  netMonthlyTotalIncomeSecondaryApplicant: number | null;
  hasSecondApplicant: boolean;
}>();

const emits = defineEmits<{
  (e: 'update:netMonthlyTotalIncomePrimaryApplicant', value: number | null): void;
  (e: 'update:netMonthlyTotalIncomeSecondaryApplicant', value: number | null): void;
}>();
</script>

<template>
  <div class="block">
    <h3 class="mb-4 mt-6 break-words text-2xl font-semibold leading-7 tracking-tight text-gray-900">Income</h3>

    <label class="text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Net Monthly Income (Primary Applicant)</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      The combined after tax monthly income for the primary applicant.
    </p>
    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="netMonthlyTotalIncomePrimaryApplicantField"
        :min="0"
        :model-value="netMonthlyTotalIncomePrimaryApplicant"
        @update:model-value="emits('update:netMonthlyTotalIncomePrimaryApplicant', $event)"
      />
    </div>

    <label
      v-if="hasSecondApplicant"
      class="mt-4 block text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Net Monthly Income (Secondary Applicant)</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600" v-if="hasSecondApplicant">
      The combined after tax monthly income for the secondary applicant, if applicable.
    </p>
    <div class="p-inputgroup flex-1" v-if="hasSecondApplicant">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="netMonthlyTotalIncomeSecondaryApplicantField"
        :min="0"
        :model-value="netMonthlyTotalIncomeSecondaryApplicant"
        @update:model-value="emits('update:netMonthlyTotalIncomeSecondaryApplicant', $event)"
      />
    </div>
  </div>
</template>
