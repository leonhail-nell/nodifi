<script setup lang="ts">
import type { LoanType } from '@/Components';
import { CustomerDetailsStep, LoanTypeStep, RequirementsStep, Step, Stepper, SuccessStep } from '@/Components';
import { useOwnerAssignmentModal, useSharedData } from '@/Composables';
import { CustomerDetailsStepValidator } from '@/Constants';
import { useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { useStepper } from '@vueuse/core';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import type { DynamicDialogCloseOptions } from 'primevue/dynamicdialogoptions';
import { ref } from 'vue';
import type { Requirement } from './RequirementsStep.vue';

const form = useForm<{
  group_id: string | null;
  owner_user_id: string | null;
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
  group_id: null,
  owner_user_id: null,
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
const { user } = useSharedData();
const props = defineProps<{ users: App.Data.UserListData[]; success: boolean }>();
const acceptedRequirements = ref<Requirement[]>([]);

async function submit() {
  if (await v.value.$getResultsForChild(CustomerDetailsStepValidator)?.$validate()) {
    form.submit('post', route('inertia.tickflick.store'), {
      onSuccess: () => {
        stepper.goTo('success');
      },
    });
  }
}

const stepper = useStepper({
  requirements: {
    title: 'Requirements',
    isValid: () => acceptedRequirements.value.length === requirements.value.length,
    back: {
      label: 'Back',
      action: () => stepper.goToPrevious(),
    },
    next: {
      label: 'Next',
      action: () => stepper.goToNext(),
    },
  },
  loan_type: {
    title: 'Loan Type',
    isValid: () => true,
    back: {
      label: 'Back',
      action: () => stepper.goToPrevious(),
    },
    next: null,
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
          group_id: null || '',
          owner_user_id: form.owner_user_id ?? '',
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
        acceptedRequirements.value = [];
        stepper.goTo('requirements');
      },
    },
  },
});

function onClose(options: DynamicDialogCloseOptions) {
  if (options.type === 'dialog-close' || !options.data?.success || !options.data.user || !options.data.group) {
    return;
  }

  if (options.data.success) {
    form.owner_user_id = options.data.user.id;
    form.group_id = options.data.group.id;
    stepper.goToNext();
  }
}

const { open } = useOwnerAssignmentModal(user, props.users, onClose);

const requirements = ref<Requirement[]>([
  {
    id: 'req1',
    label:
      'The customer is aware I am making this referral to Nodifi and that they will be receiving an SMS from Nodifi requesting digital privacy consent',
  },
  { id: 'req2', label: 'I have not quoted any rates, repayments, or lender recommendations to the client' },
]);

function onClickLoanType(loanType: LoanType) {
  form['loan_type'] = loanType.loanType;
  form['application_type'] = loanType.applicationType;
  open();
}
</script>

<template>
  <div class="col-span-12 mb-6">
    <div class="text-xl font-bold uppercase tracking-widest text-primary-400">Submit</div>
    <div class="text-4xl font-bold text-gray-800">Tick n Flick</div>
  </div>
  <div class="h-fit rounded-xl bg-white p-6 shadow-md sm:h-1 sm:min-h-2xl">
    <div class="flex h-full flex-col">
      <div class="grow">
        <Stepper :step="stepper.index.value">
          <div class="flex h-full justify-center">
            <Step>
              <RequirementsStep :requirements="requirements" v-model:accepted-requirements="acceptedRequirements" />
            </Step>
            <Step>
              <LoanTypeStep
                @clicked="onClickLoanType"
                @confirm-business-use="form['finance_for_business_purposes'] = 'Yes'"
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
            <Step class="flex grow items-center justify-center self-start">
              <SuccessStep class="self-start" :form="form" />
            </Step>
          </div>
        </Stepper>
      </div>
      <div class="flex justify-between gap-x-2">
        <div>
          <Button
            v-if="!stepper.isFirst.value && stepper.current.value.back"
            @click="stepper.current.value.back?.action && stepper.current.value.back.action()"
            outlined
            :label="stepper.current.value.back.label"
          ></Button>
        </div>
        <div>
          <Button
            v-if="stepper.current.value.next"
            @click="stepper.current.value.next && stepper.current.value.next.action()"
            :disabled="!stepper.current.value.isValid() || form.processing"
            :label="stepper.current.value.next.label"
          ></Button>
        </div>
      </div>
    </div>
  </div>
</template>
