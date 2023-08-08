<script setup lang="ts">
import type { ResidentialSituationType } from '@/Types/MyLeadGenerator';
import { ResidentialSituation, StepNames } from '@/Types/MyLeadGenerator';
import { RadioGroup, RadioGroupOption } from '@headlessui/vue';
import { CalendarIcon } from '@heroicons/vue/24/outline';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import Calendar from 'primevue/calendar';
import { ref } from 'vue';

defineProps<{
  title: string;
}>();

const residentialSituationOptions = Object.values(ResidentialSituation);
const residentialSituation = ref<ResidentialSituationType>();
const moveInDate = ref<Date>();

const rules = {
  residentialSituation: {
    required: helpers.withMessage('Please select your residential situation.', required),
  },
  moveInDate: { required: helpers.withMessage('Please select a move in date.', required) },
};

const v = useVuelidate(
  rules,
  {
    residentialSituation,
    moveInDate,
  },
  { $registerAs: StepNames.residential }
);
</script>

<template>
  <div class="nd-flex nd-w-full nd-flex-col nd-items-center">
    <h1 class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
      {{ title }}
    </h1>
    <span class="nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600"
      >What is your current living situation?</span
    >
    <RadioGroup
      v-model="residentialSituation"
      class="nd-grid nd-w-full nd-grid-cols-1 sm:nd-grid-cols-2 @3xl:nd-grid-cols-3 nd-justify-center nd-gap-3 nd-py-6"
    >
      <RadioGroupOption
        v-for="(type, idx) in residentialSituationOptions"
        :key="idx"
        v-slot="{ checked }"
        :value="type"
      >
        <div
          class="nd-w-54 nd-grid nd-h-20 nd-cursor-pointer nd-place-content-center nd-rounded-md nd-px-3 nd-py-4 nd-shadow nd-transition-all"
          :class="[
            checked ? 'nd-bg-primary-500 nd-text-white nd-shadow-md' : 'nd-bg-white nd-text-black',
            v.residentialSituation.$errors.length && 'nd-border nd-border-red-400',
          ]"
        >
          <div class="nd-text-center nd-font-semibold">{{ type }}</div>
        </div>
      </RadioGroupOption>
    </RadioGroup>
    <div class="nd-flex nd-justify-center nd--mt-3">
      <small class="p-error" id="input-error">{{ v.residentialSituation.$errors[0]?.$message || '&nbsp;' }}</small>
    </div>
    <div class="nd-flex nd-flex-col nd-gap-y-6 nd-mb-6 nd-w-full">
      <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">When did you move in?</div>
      <div class="nd-w-full @3xl:nd-w-80 nd-text-center nd-place-self-center">
        <Calendar
          id="nod-calendar"
          v-model="moveInDate"
          show-icon
          class="nd-w-full"
          :class="{
            'p-invalid': v.moveInDate.$errors?.length,
          }"
          :max-date="new Date()"
          date-format="dd/mm/yy"
          ><template #dropdownicon> <component :is="CalendarIcon" class="nd-h-6 nd-w-6"></component> </template
        ></Calendar>
        <div class="nd-flex nd-justify-center">
          <small class="p-error" id="input-error">{{ v.moveInDate.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
      </div>
    </div>
  </div>
</template>
