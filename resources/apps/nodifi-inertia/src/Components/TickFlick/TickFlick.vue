<script setup lang="ts">
  import { CustomerDetailsStep, RequirementsStep, Step, Stepper, SuccessStep } from '@/Components';
  import { Title } from '@/Components/Common/Page';
  import { useEmbed } from '@/Composables';
  import { CustomerDetailsStepValidator, NodifiIntegrations } from '@/Constants';
  import type { TickFlickLoanTypeOption } from '@/Types';
  import { useForm } from '@inertiajs/vue3';
  import { NodifiEnumValuesAppLoanType } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { useStepper } from '@vueuse/core';
  import { camelCase } from 'lodash';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import { computed, ref } from 'vue';
  import type { Acknowledgement } from './RequirementsStep.vue';

  const form = useForm<{
    group_id?: string;
    owner_user_id?: string;
    loan_type: string;
    application_type: string;
    finance_for_business_purposes: 'No' | 'Yes';
    person_1_first_name: string;
    person_1_last_name: string;
    person_1_email: string;
    person_1_mobile: string;
    person_1_other_phone: string;
    notes: string;
  }>({
    group_id: undefined,
    owner_user_id: undefined,
    loan_type: '',
    application_type: '',
    finance_for_business_purposes: 'No',
    person_1_first_name: '',
    person_1_last_name: '',
    person_1_email: '',
    person_1_mobile: '',
    person_1_other_phone: '',
    notes: '',
  });

  const v = useVuelidate();
  defineProps<{ success: boolean }>();
  const acceptedAcknowledgements = ref<Acknowledgement[]>([]);

  const acknowledgements = ref<Acknowledgement[]>([
    {
      id: 'acknowledgement1',
      value: false,
      label:
        'The customer is aware I am making this referral to Nodifi and that they will be receiving an SMS from Nodifi requesting digital privacy consent',
    },
    {
      id: 'acknowledgement2',
      value: false,
      label: 'I have not quoted any rates, repayments, or lender recommendations to the client',
    },
  ]);

  const selectedUser = ref<App.Data.UserData | App.Data.UserListData | undefined>();
  const selectedGroup = ref<App.Data.Groups.GroupData | App.Data.Groups.GroupListData | undefined>();
  const selectedLoanType = ref<TickFlickLoanTypeOption>();
  const confirmBusinessUse = ref(false);
  const embed = useEmbed();

  const isBusinessUse = computed(
    () =>
      selectedLoanType.value?.value === NodifiEnumValuesAppLoanType.CommercialAsset ||
      selectedLoanType.value?.value === NodifiEnumValuesAppLoanType.BusinessFunding
  );

  const isValidRequirements = computed(
    () =>
      acceptedAcknowledgements.value.length === acknowledgements.value.length &&
      selectedUser.value &&
      selectedGroup.value &&
      selectedLoanType.value &&
      (!isBusinessUse.value || confirmBusinessUse.value)
  );

  async function submit() {
    if (await v.value.$getResultsForChild(CustomerDetailsStepValidator)?.$validate()) {
      form.submit('post', route('inertia.tickflick.store'), {
        onSuccess: () => {
          stepper.goTo('success');
        },
      });
    }
  }

  function saveRequirements() {
    form.group_id = selectedGroup.value?.id;
    form.owner_user_id = selectedUser.value?.id;
    form.loan_type = String(selectedLoanType.value?.loanType);
    form.application_type = String(selectedLoanType.value?.applicationType);
    form.finance_for_business_purposes = confirmBusinessUse.value ? 'Yes' : 'No';
    stepper.goToNext();
  }

  const stepper = useStepper({
    requirements: {
      title: 'Requirements',
      isValid: () => isValidRequirements.value,
      back: {
        label: 'Back',
        action: () => stepper.goToPrevious(),
      },
      next: {
        label: 'Next',
        action: () => saveRequirements(),
      },
    },
    customer_details: {
      title: 'Customer Details',
      isValid: () => true,
      back: {
        label: 'Back',
        action: () => {
          stepper.goToPrevious();
        },
      },
      next: {
        label: 'Create Tick n Flick',
        action: () => submit(),
      },
    },
    success: {
      title: 'Success',
      isValid: () => true,
      back: null,
      next: {
        label: 'Start Again',
        action: () => {
          form.defaults({
            group_id: undefined,
            owner_user_id: form.owner_user_id ?? undefined,
            loan_type: '',
            application_type: '',
            finance_for_business_purposes: 'No',
            person_1_first_name: '',
            person_1_last_name: '',
            person_1_mobile: '',
            person_1_other_phone: '',
            person_1_email: '',
            notes: '',
          });
          form.reset();
          selectedLoanType.value = undefined;
          confirmBusinessUse.value = false;
          acknowledgements.value = acknowledgements.value.map((ack) => ({
            ...ack,
            value: false,
          }));
          acceptedAcknowledgements.value = [];
          stepper.goTo('requirements');
        },
      },
    },
  });

  function onBack() {
    window.location.href = route('inertia.new-referral');
  }
</script>

<template>
  <div class="mx-auto mt-6 max-w-3xl p-6">
    <Title sub-page="New Tick’n’Flick">
      <template #actions>
        <Button
          class="!ml-auto"
          outline
          plain
          label="Back"
          @click="onBack"
          v-if="embed === NodifiIntegrations.salesforce"
        />
      </template>
    </Title>

    <div class="mt-9 flex flex-col space-y-9">
      <Stepper :step="stepper.index.value">
        <Step>
          <RequirementsStep
            :is-business-use="isBusinessUse"
            v-model:confirm-business-use="confirmBusinessUse"
            v-model:selected-group="selectedGroup"
            v-model:selected-user="selectedUser"
            v-model:selected-loan-type="selectedLoanType"
            v-model:accepted-acknowledgements="acceptedAcknowledgements"
            v-model:business-use-confirmation="confirmBusinessUse"
            :acknowledgements="acknowledgements"
          />
        </Step>
        <Step class="grow">
          <CustomerDetailsStep
            v-model:firstname="form.person_1_first_name"
            v-model:lastname="form.person_1_last_name"
            v-model:mobile="form.person_1_mobile"
            v-model:other-phone="form.person_1_other_phone"
            v-model:email="form.person_1_email"
            v-model:notes="form.notes"
          />
        </Step>
        <Step class="grow">
          <SuccessStep :form="form" />
        </Step>
      </Stepper>
    </div>
    <div class="flex justify-between gap-x-2">
      <div>
        <Button
          v-if="!stepper.isFirst.value && stepper.current.value.back"
          id="createTicknFlickPreviousStep"
          @click="stepper.current.value.back?.action && stepper.current.value.back.action()"
          outlined
          :label="stepper.current.value.back.label"
        ></Button>
      </div>
      <div>
        <Button
          v-if="stepper.current.value.next"
          :id="`${camelCase(stepper.current.value.next.label)}Step`"
          @click="stepper.current.value.next && stepper.current.value.next.action()"
          :disabled="!stepper.current.value.isValid() || form.processing"
          :label="stepper.current.value.next.label"
        ></Button>
      </div>
    </div>
  </div>
</template>
