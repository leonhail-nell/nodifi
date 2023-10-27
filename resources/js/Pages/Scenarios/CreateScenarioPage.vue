<script setup lang="ts">
import { Step, Stepper } from '@/Components';
import { CreateApplicationOwnerAssignment } from '@/Components/CreateApplication';
import CompletedStep from '@/Components/Scenarios/CompletedStep.vue';
import DetailsStep from '@/Components/Scenarios/DetailsStep.vue';
import ScenarioTypes from '@/Components/Scenarios/ScenarioTypes.vue';
import { useErrors } from '@/Composables';
import { SCENARIO_DETAILS_VALIDATOR_NAME } from '@/Constants/Scenarios';
import {
  EnumsScenariosScenarioType,
  type ScenarioDetails,
  type ScenarioForm,
  type TypeOfEnumsScenariosScenarioType,
} from '@/Types';
import { Head, useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { useStepper } from '@vueuse/core';
import { camelCase } from 'lodash';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import { computed, onMounted, ref } from 'vue';

const loading = ref(false);
const selectedLoanType = ref<TypeOfEnumsScenariosScenarioType | undefined>();
const selectedUser = ref<App.Data.UserData | App.Data.UserListData | undefined>();
const selectedGroup = ref<App.Data.Groups.GroupData | App.Data.Groups.GroupListData | undefined>();

const isValidScenarios = computed(() => selectedGroup.value?.id && selectedUser.value?.id && selectedLoanType.value);

const v = useVuelidate();
const { toastErrors } = useErrors();
const stepper = useStepper({
  type: {
    title: 'Select Scenario Type',
    isValid: () => isValidScenarios.value,
    back: null,
    next: {
      label: 'Next',
      action: () => onSubmitScenario(),
    },
  },
  details: {
    title: 'Customer Details',
    isValid: () => true,
    back: {
      label: 'Back',
      action: () => stepper.goToPrevious(),
    },
    next: {
      label: 'Create Scenario',
      action: () => onDetailsStepCompleted(),
    },
  },
  created: {
    title: 'Scenario Created',
    back: null,
    next: null,
  },
});
const form = useForm<ScenarioForm>({
  type: EnumsScenariosScenarioType.Consumer,
  owner: 0,
  group: 0,
  abn: '',
  gst: false,
  name: '',
  description: '',
  strengths: '',
  concerns: '',
  notes: '',
});

onMounted(() => toastErrors());

function onScenarioSelected(type: TypeOfEnumsScenariosScenarioType) {
  selectedLoanType.value = type;
  form.type = type;
}

function onSubmitScenario() {
  form.owner = selectedUser.value?.id;
  form.group = selectedGroup.value?.id;
  stepper.goToNext();
}

function onDetailsStepChanged(details: ScenarioDetails) {
  form.name = details.name;
  form.description = details.description;
  form.strengths = details.strengths;
  form.concerns = details.concerns;
  form.notes = details.notes;
}

async function onDetailsStepCompleted() {
  if (await v.value.$getResultsForChild(SCENARIO_DETAILS_VALIDATOR_NAME)?.$validate()) {
    loading.value = true;
    form.submit('post', route('inertia.scenarios.store'), {
      onSuccess: () => stepper.goToNext(),
      onError: () => toastErrors(),
      onFinish: () => (loading.value = false),
    });
  }
}
</script>

<template>
  <div class="w-full">
    <Head title="New Scenario" />

    <div class="mx-auto mt-6 max-w-3xl p-6">
      <div class="flex flex-col justify-between">
        <div v-if="!stepper.isLast.value" class="text-4xl font-bold text-neutral-800">New Scenario</div>
        <Stepper :step="stepper.index.value">
          <Step>
            <div class="mt-9 flex w-full flex-col">
              <CreateApplicationOwnerAssignment
                @selected-user="selectedUser = $event"
                @selected-group="selectedGroup = $event"
              />
              <div class="text-neutralbg-red-800 mb-3 mt-6 text-xl font-semibold">Scenario Type</div>
              <ScenarioTypes :model-value="selectedLoanType" @update:model-value="onScenarioSelected" />
            </div>
          </Step>

          <Step>
            <DetailsStep class="mt-9 flex w-full flex-col" :scenario-type="form.type" @changed="onDetailsStepChanged" />
          </Step>

          <Step>
            <CompletedStep class="mt-9" />
          </Step>
        </Stepper>

        <div class="flex justify-between py-6">
          <div>
            <Button
              id="createScenarioPreviousStep"
              v-if="!stepper.isFirst.value && stepper.current.value.back"
              @click="stepper.current.value.back?.action && stepper.current.value.back.action()"
              :disabled="loading"
              outlined
              :label="stepper.current.value.back.label"
            />
          </div>

          <div>
            <Button
              :id="`${camelCase(stepper.current.value.title)}NextStep`"
              v-if="stepper.current.value.next"
              @click="stepper.current.value.next && stepper.current.value.next.action()"
              :disabled="!stepper.current.value.isValid() || loading"
              :label="stepper.current.value.next.label"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
