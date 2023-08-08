<script setup lang="ts">
import type { CreditStatusType } from '@/Types/MyLeadGenerator';
import { BinaryQuestion, CreditStatus, StepNames } from '@/Types/MyLeadGenerator';
import { RadioGroup, RadioGroupOption } from '@headlessui/vue';
import { CalendarIcon } from '@heroicons/vue/24/outline';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import Calendar from 'primevue/calendar';
import { ref } from 'vue';

defineProps<{
  title: string;
}>();

const creditStatusOptions = Object.values(CreditStatus);
const previouslyBankruptOptions = [
  { label: BinaryQuestion.Yes, value: true },
  { label: BinaryQuestion.No, value: false },
];
const dateOfBirth = ref<Date>();
const creditHistory = ref<CreditStatusType>();
const previouslyBankrupt = ref<boolean>();

const rules = {
  dateOfBirth: { required: helpers.withMessage('Please select your date of birth.', required) },
  creditHistory: { required: helpers.withMessage('Please select a credit history.', required) },
  previouslyBankrupt: { required: helpers.withMessage('Please select yes or no.', required) },
};

const v = useVuelidate(
  rules,
  {
    dateOfBirth,
    creditHistory,
    previouslyBankrupt,
  },
  { $registerAs: StepNames.yourHistory }
);
</script>

<template>
  <div>
    <div class="nd-flex nd-flex-col nd-items-center">
      <h1 class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
        {{ title }}
      </h1>
      <div class="nd-flex nd-flex-col nd-gap-y-6 nd-w-full">
        <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">
          What is your date of birth?
        </div>
        <div class="nd-w-full @3xl:nd-w-80 nd-place-self-center">
          <Calendar
            id="nod-calendar"
            v-model="dateOfBirth"
            show-icon
            class="nd-w-full"
            :class="{
              'p-invalid': v.dateOfBirth.$errors?.length,
            }"
            :max-date="new Date()"
            date-format="dd/mm/yy"
            ><template #dropdownicon> <component :is="CalendarIcon" class="nd-h-6 nd-w-6"></component> </template
          ></Calendar>
          <div class="nd-flex nd-justify-center">
            <small class="p-error" id="input-error">{{ v.dateOfBirth.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
        </div>
      </div>
      <span class="nd-mt-8 nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600"
        >What is the status of your credit history?</span
      >
      <RadioGroup
        v-model="creditHistory"
        class="nd-grid nd-w-full nd-grid-cols-1 @3xl:nd-grid-cols-3 nd-justify-center nd-gap-3 nd-py-6"
      >
        <RadioGroupOption v-for="(type, idx) in creditStatusOptions" :key="idx" v-slot="{ checked }" :value="type">
          <div
            class="nd-w-54 nd-grid nd-h-20 nd-cursor-pointer nd-place-content-center nd-rounded-md nd-px-3 nd-py-4 nd-shadow nd-transition-all"
            :class="[
              checked ? 'nd-bg-primary-500 nd-text-white nd-shadow-md' : 'nd-bg-white nd-text-black',
              v.creditHistory.$errors.length && 'nd-border nd-border-red-400',
            ]"
          >
            <div class="nd-text-center nd-font-semibold">{{ type }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <div class="nd-flex nd-justify-center nd--mt-3 nd-mb-4">
        <small class="p-error" id="input-error">{{ v.creditHistory.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
      <span class="nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">Have you previously been bankrupt?</span>
      <RadioGroup
        v-model="previouslyBankrupt"
        class="nd-grid nd-grid-cols-1 nd-w-full nd-justify-center nd-gap-3 nd-py-6 @3xl:nd-grid-cols-2 @3xl:place-content-center"
      >
        <RadioGroupOption
          v-for="(option, idx) in previouslyBankruptOptions"
          :key="idx"
          v-slot="{ checked }"
          :value="option.value"
        >
          <div
            class="nd-grid nd-h-20 nd-w-full nd-cursor-pointer nd-place-content-center nd-rounded-md nd-px-3 nd-py-4 nd-shadow nd-transition-all"
            :class="[
              checked ? 'nd-bg-primary-500 nd-text-white nd-shadow-md' : 'nd-bg-white nd-text-black',
              v.previouslyBankrupt.$errors.length && 'nd-border nd-border-red-400',
            ]"
          >
            <div class="nd-text-center nd-font-semibold">{{ option.label }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <div class="nd-flex nd-justify-center nd--mt-3 nd-mb-4">
        <small class="p-error" id="input-error">{{ v.previouslyBankrupt.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
    </div>
  </div>
</template>
