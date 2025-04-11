<script setup lang="ts">
  import { SCENARIO_DETAILS_VALIDATOR_NAME } from '@/Constants/Scenarios';
  import { validAbn } from '@/Rules/validAbn';
  import { type ScenarioDetails } from '@/Types';
  import { EnumsScenariosScenarioType, type TypeOfEnumsScenariosScenarioType } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { helpers, required } from '@vuelidate/validators';
  import { debounce } from 'lodash';
  import InputText from 'primevue/inputtext';
  import SelectButton from 'primevue/selectbutton';
  import Textarea from 'primevue/textarea';
  import { reactive, ref, watch } from 'vue';

  const props = defineProps<{
    scenarioType: TypeOfEnumsScenariosScenarioType;
  }>();

  const emits = defineEmits<{
    (e: 'changed', details: ScenarioDetails): void;
  }>();

  const gstOptions = [
    { name: 'Yes', value: true },
    { name: 'No', value: false },
  ];
  const gst = ref(gstOptions[0]);

  const form = reactive({
    name: '',
    abn: '',
    gst: false,
    financialsAvailable: '',
    description: '',
    strengths: '',
    concerns: '',
    notes: '',
  });

  function onGstChanged({ value }: { value: boolean }) {
    form.gst = value;
  }

  const v = useVuelidate(
    {
      name: { required: helpers.withMessage('Please enter a name for this scenario.', required) },
      abn: {
        valid: helpers.withMessage(
          'Please enter a valid ABN.',
          (value: string) => props.scenarioType === EnumsScenariosScenarioType.Consumer || validAbn(value)
        ),
      },
      financialsAvailable: {
        required: helpers.withMessage(
          'Please enter available finances for this scenario.',
          (value) => props.scenarioType === EnumsScenariosScenarioType.Consumer || helpers.req(value)
        ),
      },
      description: { required: helpers.withMessage('Please enter a description for this scenario.', required) },
      strengths: { required: helpers.withMessage('Please enter strengths for this scenario.', required) },
      concerns: { required: helpers.withMessage('Please enter any concerns you have for this scenario.', required) },
      notes: { required: helpers.withMessage('Please enter any additional information for this scenario.', required) },
    },
    form,
    { $registerAs: SCENARIO_DETAILS_VALIDATOR_NAME }
  );

  watch(
    form,
    debounce(() => {
      emits('changed', form);
    }, 300)
  );
</script>

<template>
  <div class="w-full">
    <div class="w-full">
      <label
        class="text-sm font-semibold"
        for="scenarioName"
        >Name</label
      >
      <div class="text-xs text-gray-500">This is a name to help you identify a scenario.</div>
      <div class="mt-2">
        <InputText
          v-model="form.name"
          class="w-full"
          :class="[v.name.$errors.length && 'p-invalid']"
          id="scenarioName"
          type="text"
          @blur="v.name.$touch()"
        />
        <small
          class="p-error"
          id="scenarioNameError"
          >{{ v.name.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <div
      v-if="scenarioType === EnumsScenariosScenarioType.Commercial"
      class="grid grid-cols-1 gap-x-3 md:grid-cols-2"
    >
      <div class="w-full">
        <label
          class="text-sm font-semibold"
          for="scenarioAbn"
          >ABN</label
        >
        <div class="mt-2">
          <InputText
            v-model="form.abn"
            class="h-11 w-full"
            :class="[v.abn.$errors.length && 'p-invalid']"
            id="scenarioAbn"
            type="text"
            @blur="v.abn.$touch()"
          />
          <small
            class="p-error"
            id="scenarioAbnError"
            >{{ v.abn.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>
      <div class="w-full">
        <label
          class="text-sm font-semibold"
          for="scenarioGst"
          >Registered for GST?</label
        >
        <div class="mt-2">
          <SelectButton
            @change="(value) => onGstChanged(value.value)"
            v-model="gst"
            :options="gstOptions"
            :unselectable="true"
            option-label="name"
            class="col-span-2 flex h-11 w-full justify-between"
            id="scenarioGst"
            type="text"
            :pt="{
              button: () => ({
                class: '!w-1/2',
              }),
            }"
          />
          <small
            class="p-error"
            id="scenarioGstError"
            >&nbsp;</small
          >
        </div>
      </div>
    </div>

    <div v-if="scenarioType === EnumsScenariosScenarioType.Commercial">
      <label
        class="text-sm font-semibold"
        for="scenarioFinances"
        >Finances Available</label
      >
      <div class="text-xs text-gray-500">
        Please detail what financial or supporting documentation is available, if any.
      </div>
      <div class="mt-2">
        <Textarea
          v-model="form.financialsAvailable"
          class="w-full resize-none"
          :class="[v.financialsAvailable.$errors.length && 'p-invalid']"
          id="scenarioFinances"
          type="text"
          :auto-resize="false"
          rows="4"
          @blur="v.financialsAvailable.$touch()"
        />
        <small
          class="p-error"
          id="scenarioFinancesError"
          >{{ v.financialsAvailable.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <div class="w-full">
      <label
        class="text-sm font-semibold"
        for="scenarioDescription"
        >Scenario Description</label
      >
      <div class="text-xs text-gray-500">
        This provides the LMG Asset Finance Referral Hub the basics of the scenario, such as what the applicant is
        looking to purchase.
      </div>
      <div class="mt-2">
        <Textarea
          v-model="form.description"
          class="w-full resize-none"
          :class="[v.description.$errors.length && 'p-invalid']"
          id="scenarioDescription"
          type="text"
          :auto-resize="false"
          rows="4"
          @blur="v.description.$touch()"
        />
        <small
          class="p-error"
          id="scenarioDescriptionError"
          >{{ v.description.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <div class="w-full">
      <label
        class="text-sm font-semibold"
        for="scenarioStrengths"
        >Strengths</label
      >
      <div class="text-xs text-gray-500">List any factors you see as being strengths for the application.</div>
      <div class="mt-2">
        <Textarea
          v-model="form.strengths"
          class="w-full resize-none"
          :class="[v.strengths.$errors.length && 'p-invalid']"
          id="scenarioStrengths"
          type="text"
          :auto-resize="false"
          rows="4"
          @blur="v.strengths.$touch()"
        />
        <small
          class="p-error"
          id="scenarioStrengthsError"
          >{{ v.strengths.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <div class="w-full">
      <label
        class="text-sm font-semibold"
        for="scenarioConcerns"
        >Concerns</label
      >
      <div class="text-xs text-gray-500">
        List any issues you feel are a concern for the application that may impact the ability for the loan to be
        approved.
      </div>
      <div class="mt-2">
        <Textarea
          v-model="form.concerns"
          class="w-full resize-none"
          :class="[v.concerns.$errors.length && 'p-invalid']"
          id="scenarioConcerns"
          type="text"
          :auto-resize="false"
          rows="4"
          @blur="v.concerns.$touch()"
        />
        <small
          class="p-error"
          id="scenarioConcernsError"
          >{{ v.concerns.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>

    <div class="w-full">
      <label
        class="text-sm font-semibold"
        for="scenarioNotes"
        >Additional Information</label
      >
      <div class="text-xs text-gray-500">
        Please provide any additional information you feel is relevant to the application so the LMG Asset Finance team
        can best answer the scenario.
      </div>
      <div class="mt-2">
        <Textarea
          v-model="form.notes"
          class="w-full resize-none"
          :class="[v.notes.$errors.length && 'p-invalid']"
          id="scenarioNotes"
          type="text"
          :auto-resize="false"
          rows="4"
          @blur="v.notes.$touch()"
        />
        <small
          class="p-error"
          id="scenarioNotesError"
          >{{ v.notes.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>
  </div>
</template>
