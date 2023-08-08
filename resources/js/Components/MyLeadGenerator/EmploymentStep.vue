<script setup lang="ts">
import type { EmploymentJobStatusType } from '@/Types/MyLeadGenerator';
import { EmploymentJobStatus, StepNames } from '@/Types/MyLeadGenerator';
import { RadioGroup, RadioGroupOption } from '@headlessui/vue';
import { CalendarIcon } from '@heroicons/vue/24/outline';
import useVuelidate from '@vuelidate/core';
import { helpers, required } from '@vuelidate/validators';
import Calendar from 'primevue/calendar';
import { ref } from 'vue';

defineProps<{
  title: string;
}>();

const employmentJobStatusOptions = Object.values(EmploymentJobStatus);
const employmentJobStatus = ref<EmploymentJobStatusType>();
const employmentStartDate = ref<Date>();

const rules = {
  employmentJobStatus: { required: helpers.withMessage('Please select an employment job status.', required) },
  employmentStartDate: { required: helpers.withMessage('Please enter an employment start date.', required) },
};

const v = useVuelidate(
  rules,
  {
    employmentJobStatus,
    employmentStartDate,
  },
  { $registerAs: StepNames.employment }
);

function humanReadableEmploymentStatus(status: App.Nodifi.Enum.Values.EmploymentJobStatus) {
  switch (status) {
    case EmploymentJobStatus.FullTime:
      return 'Full Time';
    case EmploymentJobStatus.PartTime:
      return 'Part Time';
    case EmploymentJobStatus.SoleTrader:
      return 'Self Employed';
    case EmploymentJobStatus.Casual:
      return 'Casual';
  }
  return undefined;
}
</script>

<template>
  <div>
    <div class="nd-flex nd-flex-col nd-items-center">
      <h1 class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
        {{ title }}
      </h1>
      <span class="nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600"
        >What is your current employment situation?</span
      >
      <RadioGroup
        v-model="employmentJobStatus"
        class="nd-grid nd-w-full nd-grid-cols-1 @xl:nd-grid-cols-2 nd-justify-center nd-gap-3 nd-py-6"
      >
        <RadioGroupOption
          v-for="(type, idx) in employmentJobStatusOptions"
          :key="idx"
          v-slot="{ checked }"
          :value="type"
        >
          <div
            class="nd-w-54 nd-grid nd-h-20 nd-cursor-pointer nd-place-content-center nd-rounded-md nd-px-3 nd-py-4 nd-shadow nd-transition-all"
            :class="[
              checked ? 'nd-bg-primary-500 nd-text-white nd-shadow-md' : 'nd-bg-white nd-text-black',
              v.employmentJobStatus.$errors.length && 'nd-border nd-border-red-400',
            ]"
          >
            <div class="nd-text-center nd-font-semibold">{{ humanReadableEmploymentStatus(type) }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <div class="nd-flex nd-justify-center nd--mt-3 nd-mb-4">
        <small class="p-error" id="input-error">{{ v.employmentJobStatus.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
      <div class="nd-flex nd-flex-col nd-gap-y-6 nd-w-full nd-mb-6">
        <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">When did you start?</div>
        <div class="nd-w-full @3xl:nd-w-80 nd-text-center nd-place-self-center">
          <Calendar
            id="nod-calendar"
            v-model="employmentStartDate"
            show-icon
            class="nd-w-full"
            :class="{
              'p-invalid': v.employmentStartDate.$errors?.length,
            }"
            :max-date="new Date()"
            date-format="dd/mm/yy"
            ><template #dropdownicon> <component :is="CalendarIcon" class="nd-h-6 nd-w-6"></component> </template
          ></Calendar>
          <div class="nd-flex nd-justify-center">
            <small class="p-error" id="input-error">{{ v.employmentStartDate.$errors[0]?.$message || '&nbsp;' }}</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
