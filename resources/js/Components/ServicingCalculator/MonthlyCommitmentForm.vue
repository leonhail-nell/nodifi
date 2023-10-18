<script setup lang="ts">
import InputNumber from 'primevue/inputnumber';

defineProps<{
  newCommitmentMonthlyPayment: number | null;
}>();

const emits = defineEmits<{
  (e: 'update:newCommitmentMonthlyPayment', value: number | null): void;
}>();
</script>

<template>
  <div class="block">
    <h3 class="mb-4 mt-6 break-words text-2xl font-semibold leading-7 tracking-tight text-gray-900">New Loan</h3>

    <label class="text-base font-semibold leading-normal tracking-tight text-gray-900">New Payment Estimate</label>
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      This is an estimate of the monthly repayment of the new loan.
    </p>
    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="newCommitmentMonthlyPaymentField"
        :min="0"
        :model-value="newCommitmentMonthlyPayment"
        @update:model-value="emits('update:newCommitmentMonthlyPayment', $event)"
      />
    </div>
  </div>
</template>
