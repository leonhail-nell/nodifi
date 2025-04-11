<script setup lang="ts">
  import { EmploymentType, PayGEmploymentType, SelfEmployedEmploymentType, StepNames } from '@/Types/MyLeadGenerator';
  import { RadioGroup, RadioGroupOption } from '@headlessui/vue';
  import type { TypeOfNodifiEnumValuesEmploymentJobStatus } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { helpers, required } from '@vuelidate/validators';
  import { computed, ref } from 'vue';
  import { NodDatePicker } from '../Common';

  defineProps<{
    title: string;
  }>();

  const employmentJobStatus = ref<TypeOfNodifiEnumValuesEmploymentJobStatus>();

  const employmentTypeOptions = Object.values(EmploymentType);
  const employmentType = ref();
  const employmentSubTypeOptions = ref();
  const employmentSubType = ref();
  const employmentStartDate = ref<Date>();

  computed(() => {
    if (employmentType.value === EmploymentType.PAYG) {
      return Object.values(PayGEmploymentType);
    }

    if (employmentType.value === EmploymentType.SelfEmployed) {
      return Object.values(SelfEmployedEmploymentType);
    }

    return [];
  });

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

  function formatEmploymentType(employmentType: string) {
    return employmentType.replace('Self-Employed - ', '').replace('-', ' ');
  }

  function onUpdateEmploymentType() {
    employmentSubType.value = undefined;
    employmentJobStatus.value = employmentType.value === EmploymentType.Other ? 'Other Income' : undefined;

    if (employmentType.value === EmploymentType.PAYG) {
      employmentSubTypeOptions.value = Object.values(PayGEmploymentType);
    }

    if (employmentType.value === EmploymentType.SelfEmployed) {
      employmentSubTypeOptions.value = Object.values(SelfEmployedEmploymentType);
    }
  }

  function onUpdateEmploymentSubType() {
    employmentJobStatus.value = employmentSubType.value;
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
        v-model="employmentType"
        class="nd-grid nd-w-full nd-grid-cols-1 @xl:nd-grid-cols-3 nd-justify-center nd-gap-3 nd-py-6"
        @update:model-value="onUpdateEmploymentType"
      >
        <RadioGroupOption
          v-for="(type, idx) in employmentTypeOptions"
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
            <div class="nd-text-center nd-font-semibold">{{ formatEmploymentType(type) }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <RadioGroup
        v-if="employmentType && employmentType !== EmploymentType.Other"
        v-model="employmentSubType"
        class="nd-grid nd-w-full nd-grid-cols-1 @xl:nd-grid-cols-3 nd-justify-center nd-gap-3 nd-py-6"
        @update:model-value="onUpdateEmploymentSubType"
      >
        <RadioGroupOption
          v-for="(type, idx) in employmentSubTypeOptions"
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
            <div class="nd-text-center nd-font-semibold">{{ formatEmploymentType(type) }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <div class="nd-flex nd-justify-center nd--mt-3 nd-mb-4">
        <small
          class="p-error"
          id="input-error"
          >{{ v.employmentJobStatus.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
      <div class="nd-flex nd-flex-col nd-gap-y-6 nd-w-full nd-mb-6">
        <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">When did you start?</div>
        <div class="nd-w-full @3xl:nd-w-80 nd-text-center nd-place-self-center">
          <NodDatePicker
            id="nod-calendar"
            auto-apply
            class="nd-w-full"
            v-model="employmentStartDate"
            placeholder="DD/MM/YYYY"
            :max-date="new Date()"
            :enable-time-picker="false"
          />
          <div class="nd-flex nd-justify-center">
            <small
              class="p-error"
              id="input-error"
              >{{ v.employmentStartDate.$errors[0]?.$message || '&nbsp;' }}</small
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
