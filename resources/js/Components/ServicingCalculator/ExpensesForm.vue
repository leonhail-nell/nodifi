<script setup lang="ts">
import InputNumber from 'primevue/inputnumber';

defineProps<{
  accommodationExpense: number | null;
  creditCardLimit: number | null;
  otherLiabilityExpenses: number | null;
  generalLivingDeclared: number | null;
  ownerOccupiedMortgageBalance: number | null;
  isMortgage: boolean;
}>();

const emits = defineEmits<{
  (e: 'update:accommodationExpense', value: number | null): void;
  (e: 'update:creditCardLimit', value: number | null): void;
  (e: 'update:otherLiabilityExpenses', value: number | null): void;
  (e: 'update:generalLivingDeclared', value: number | null): void;
  (e: 'update:ownerOccupiedMortgageBalance', value: number | null): void;
}>();
</script>

<template>
  <div class="block">
    <h3 class="mb-4 mt-6 break-words text-2xl font-semibold leading-7 tracking-tight text-gray-900">Expenses</h3>

    <label class="text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Monthly Accommodation Expenses *</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      Accommodation expense will include rent, board, mortgage payment, etc
    </p>
    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        :min="0"
        id="accommodationExpenseField"
        :model-value="accommodationExpense"
        @update:model-value="emits('update:accommodationExpense', $event)"
      />
    </div>

    <label class="mt-4 block text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Credit Card Limit</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">Combined limit of credit cards.</p>
    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="creditCardLimitField"
        :min="0"
        :model-value="creditCardLimit"
        @update:model-value="emits('update:creditCardLimit', $event)"
      />
    </div>

    <div class="relative mt-4" v-if="isMortgage">
      <label class="block text-base font-semibold leading-normal tracking-tight text-gray-900">Mortgage Balance</label>
      <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
        The outstanding balance of the owner occupied mortgage, if applicable.
      </p>
      <div class="p-inputgroup flex-1">
        <span class="p-inputgroup-addon">$</span>
        <InputNumber
          id="ownerOccupiedMortgageBalance"
          :min="0"
          :model-value="ownerOccupiedMortgageBalance"
          @update:model-value="emits('update:ownerOccupiedMortgageBalance', $event)"
        />
      </div>
    </div>

    <label class="mt-4 block text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Other Liability Monthly Expenses</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      Combined monthly repayments of all other expenses for all other liabilities that are not: living expenses,
      accommodation related, or credit card related.
    </p>
    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="otherLiabilityExpensesField"
        :min="0"
        :model-value="otherLiabilityExpenses"
        @update:model-value="emits('update:otherLiabilityExpenses', $event)"
      />
    </div>
    <label class="mt-4 block text-base font-semibold leading-normal tracking-tight text-gray-900"
      >Monthly General Living Expenses</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      The declared general living expenses for full household, including spouse and dependants.
    </p>

    <div class="p-inputgroup flex-1">
      <span class="p-inputgroup-addon">$</span>
      <InputNumber
        id="generalLivingDeclaredField"
        :min="0"
        :model-value="generalLivingDeclared"
        @update:model-value="emits('update:generalLivingDeclared', $event)"
      />
    </div>
  </div>
</template>
