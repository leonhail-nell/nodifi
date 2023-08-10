<script setup lang="ts">
import type { LoanType } from '@/Components';
import { ArrowRightIcon, BanknotesIcon, BriefcaseIcon, ShieldCheckIcon, UserIcon } from '@heroicons/vue/24/outline';
import { useConfirm } from 'primevue/useconfirm';

const emits = defineEmits<{
  (e: 'clicked', event: LoanType): void;
  (e: 'confirm-business-use'): void;
}>();

const loanTypes: LoanType[] = [
  {
    text: 'Commercial Asset',
    loanType: 'Asset Finance',
    applicationType: 'Commercial - Sole Trader',
    icon: BriefcaseIcon,
  },
  { text: 'Consumer Asset', loanType: 'Asset Finance', applicationType: 'Consumer - Individual', icon: UserIcon },
  {
    text: 'Business Funding',
    loanType: 'Unsecured',
    applicationType: 'Commercial - Sole Trader',
    icon: BanknotesIcon,
  },
  { text: 'Personal Loan', loanType: 'Unsecured', applicationType: 'Consumer - Individual', icon: ShieldCheckIcon },
];
const confirm = useConfirm();

function onClick(event: LoanType) {
  if (event.text === 'Commercial Asset' || event.text === 'Business Funding') {
    confirm.require({
      header: 'Confirm Business Use',
      message: 'I confirm that the asset being purchased is more than 50% business use',
      accept: () => {
        emits('confirm-business-use');
        emits('clicked', event);
      },
    });
    return;
  }
  emits('clicked', event);
}
</script>

<template>
  <div class="grid h-full grid-cols-1 justify-items-center gap-6 p-6 sm:grid-cols-2">
    <div
      v-for="loan in loanTypes"
      @click="onClick(loan)"
      :key="loan.text"
      class="group flex h-60 w-60 cursor-pointer flex-col rounded-xl bg-primary-500 p-6 font-bold tracking-wider text-white transition-all"
    >
      <div class="flex text-lg font-normal tracking-wider">
        <component class="mr-1 inline h-6 w-6" :is="loan.icon"></component>
        {{ loan.text }}
      </div>
      <div class="mt-1 border-b border-white"></div>
      <div class="mt-auto flex flex-row-reverse font-light">
        <component class="ml-2 h-6 w-6 transition-all group-hover:translate-x-1" :is="ArrowRightIcon"></component>
        <div>Select</div>
      </div>
    </div>
  </div>
</template>
