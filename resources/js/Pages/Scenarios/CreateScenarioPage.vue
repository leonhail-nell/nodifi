<script setup lang="ts">
import { Step, Stepper } from '@/Components';
import { Title } from '@/Components/Common/Page';
import CompletedStep from '@/Components/Scenarios/CompletedStep.vue';
import DetailsStep from '@/Components/Scenarios/DetailsStep.vue';
import TypeStep from '@/Components/Scenarios/TypeStep.vue';
import { useErrors, useOwnerAssignmentModal, useSharedData } from '@/Composables';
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
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import { onMounted, ref } from 'vue';

const props = defineProps<{
  accessibleUsers: App.Data.UserListData[];
}>();

const loading = ref(false);

const v = useVuelidate();
const { user } = useSharedData();
const { toastErrors } = useErrors();
const { open, onSubmit } = useOwnerAssignmentModal(user, props.accessibleUsers);
const stepper = useStepper({
  type: {
    title: 'Select Scenario Type',
    back: null,
    next: null,
  },
  details: {
    title: 'Enter Customer Details',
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
onSubmit((options) => {
  form.owner = options.user.id;
  form.group = options.group.id;
  stepper.goToNext();
});

function onTypeStepCompleted(type: TypeOfEnumsScenariosScenarioType) {
  form.type = type;
  open();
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
  <Head title="New Scenario" />

  <Title page="New" sub-page="Scenario" />

  <div class="mt-6 w-full max-w-5xl rounded-xl border border-gray-100 bg-white shadow-sm">
    <div class="flex flex-col justify-between">
      <div class="mx-6 mb-6 mt-6 text-3xl font-bold text-primary-600">{{ stepper.current.value.title }}</div>

      <Stepper :step="stepper.index.value">
        <Step>
          <TypeStep @completed="onTypeStepCompleted" />
        </Step>

        <Step>
          <DetailsStep :scenario-type="form.type" @changed="onDetailsStepChanged" />
        </Step>

        <Step>
          <CompletedStep />
        </Step>
      </Stepper>

      <div class="flex h-32 items-end justify-between gap-x-2 rounded-b-xl bg-primary-100 p-6">
        <div>
          <Button
            v-if="!stepper.isFirst.value && stepper.current.value.back"
            @click="stepper.current.value.back?.action && stepper.current.value.back.action()"
            :disabled="loading"
            outlined
            :label="stepper.current.value.back.label"
          />
        </div>

        <div>
          <Button
            v-if="stepper.current.value.next"
            @click="stepper.current.value.next && stepper.current.value.next.action()"
            :disabled="loading"
            :label="stepper.current.value.next.label"
          />
        </div>
      </div>
    </div>
  </div>
</template>
