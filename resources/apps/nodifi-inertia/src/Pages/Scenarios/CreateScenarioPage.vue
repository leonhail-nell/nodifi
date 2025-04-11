<script setup lang="ts">
  import { RadioButtonSelection, Step, Stepper } from '@/Components';
  import { OwnerAssignment } from '@/Components/Common';
  import CompletedStep from '@/Components/Scenarios/CompletedStep.vue';
  import DetailsStep from '@/Components/Scenarios/DetailsStep.vue';
  import { useErrors } from '@/Composables';
  import { SCENARIO_DETAILS_VALIDATOR_NAME } from '@/Constants/Scenarios';
  import { type Option, type ScenarioDetails, type ScenarioForm } from '@/Types';
  import { Head, useForm } from '@inertiajs/vue3';
  import { EnumsScenariosScenarioType, type TypeOfEnumsScenariosScenarioType } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { useStepper } from '@vueuse/core';
  import { camelCase } from 'lodash';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import { computed, onMounted, ref } from 'vue';

  const scenariosTypeList: Option[] = [
    {
      id: EnumsScenariosScenarioType.Consumer,
      value: EnumsScenariosScenarioType.Consumer,
    },
    {
      id: EnumsScenariosScenarioType.Commercial,
      value: EnumsScenariosScenarioType.Commercial,
    },
  ];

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
    owner: '0',
    group: '0',
    abn: '',
    gst: false,
    name: '',
    description: '',
    strengths: '',
    concerns: '',
    notes: '',
  });

  onMounted(() => toastErrors());

  function onScenarioSelected(value?: string | boolean) {
    const val =
      value === EnumsScenariosScenarioType.Commercial
        ? EnumsScenariosScenarioType.Commercial
        : EnumsScenariosScenarioType.Consumer;
    selectedLoanType.value = val;
    form.type = val;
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
    form.gst = details.gst;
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
        <div
          v-if="!stepper.isLast.value"
          class="text-4xl font-bold text-neutral-800"
          >New Scenario</div
        >
        <Stepper :step="stepper.index.value">
          <Step>
            <div class="mt-9 flex w-full flex-col">
              <OwnerAssignment
                :selected-group="selectedGroup"
                :selected-user="selectedUser"
                @update:selected-user="selectedUser = $event"
                @update:selected-group="selectedGroup = $event"
              />
              <div class="text-neutralbg-red-800 mb-3 mt-6 text-xl font-semibold">Scenario Type</div>
              <div class="grid grid-cols-1 gap-x-5 gap-y-3 md:grid-cols-2">
                <RadioButtonSelection
                  v-for="option in scenariosTypeList"
                  :key="String(option.id)"
                  class="min-h-12 min-w-80"
                  :model-value="selectedLoanType"
                  :value="option.value"
                  :display="String(option.id)"
                  @update:model-value="onScenarioSelected"
                />
              </div>
            </div>
          </Step>

          <Step>
            <DetailsStep
              class="mt-9 flex w-full flex-col"
              :scenario-type="form.type"
              @changed="onDetailsStepChanged"
            />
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
