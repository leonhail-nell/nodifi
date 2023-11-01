<script setup lang="ts">
import { useHttp, useSharedData } from '@/Composables';
import { ApplicationActions, ApplicationInertia, ApplicationPages } from '@/Constants';
import {
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationTarget,
  type TypeOfNodifiEnumValuesApplicationStage,
} from '@/Types';
import { router, useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { email, helpers, required } from '@vuelidate/validators';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import Divider from 'primevue/divider';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { computed, onMounted, reactive, ref } from 'vue';

interface ButtonProps {
  label: string;
  route: string;
  callback: () => void;
  disabled?: boolean;
}

const props = defineProps<{
  application: App.Data.Applications.ApplicationData;
}>();

const statusMap = ref();
const showInviteModal = ref(false);
const showStatusModal = ref(false);
const statusOptions = ref([
  { id: NodifiEnumValuesApplicationStatus.Draft, value: 'Draft' },
  { id: NodifiEnumValuesApplicationStatus.Review, value: 'Review' },
  { id: NodifiEnumValuesApplicationStatus.Submitted, value: 'Submitted' },
  { id: NodifiEnumValuesApplicationStatus.Approved, value: 'Approved' },
  { id: NodifiEnumValuesApplicationStatus.Committed, value: 'Committed' },
  { id: NodifiEnumValuesApplicationStatus.ClosedLost, value: 'Closed - Lost' },
  { id: NodifiEnumValuesApplicationStatus.ClosedWon, value: 'Closed - Won' },
]);

const { user } = useSharedData();
const { getApplicationStatuses } = useHttp();

const form = reactive({
  email: '',
});

const statusForm = reactive({
  status: props.application.status,
  stage: props.application.stage,
});

const v = useVuelidate(
  {
    email: {
      required: helpers.withMessage('Please enter an email address.', required),
      email: helpers.withMessage('Please enter a valid email address.', email),
    },
  },
  form
);

const statusV = useVuelidate(
  {
    status: {
      required: helpers.withMessage('Please select a status.', required),
    },
    stage: {
      required: helpers.withMessage('Please select a stage.', required),
    },
  },
  statusForm
);

const stageOptions = computed(() => {
  const applicableStages = statusMap.value?.filter(
    (i: { status: string; stages: string[] }) => i.status === statusForm.status
  )[0];
  return applicableStages?.stages?.map((i: string) => ({ id: i, value: i })) || [];
});

const showSubmit = (type: string) => {
  const { assister } = user.userSettings;
  const { status, referralType, isCommercial, target } = props.application;

  const isSubmitToHub = type === ApplicationPages.SubmitToHub;
  const isSubmitToLender = type === ApplicationPages.SubmitToLender;

  if (isSubmitToHub && assister) return false;
  if (isSubmitToHub && referralType === 'Co-Pilot' && isCommercial) return true;
  if (isSubmitToHub && target === NodifiEnumValuesApplicationTarget.Assister) return true;

  if (isSubmitToLender && assister && status === NodifiEnumValuesApplicationStatus.Review) return true;
  if (isSubmitToLender && target === NodifiEnumValuesApplicationTarget.Lender) return true;

  return false;
};

const ApplicationActionMap: Record<string, ButtonProps> = {
  [ApplicationActions.Status]: {
    label: ApplicationPages.Status,
    route: ApplicationInertia.Status,
    callback: () => (showStatusModal.value = true),
  },
  [ApplicationActions.Invite]: {
    label: ApplicationPages.Invite,
    route: ApplicationInertia.Invite,
    callback: () => (showInviteModal.value = true),
  },
  [ApplicationActions.Edit]: {
    label: ApplicationPages.Edit,
    route: ApplicationInertia.Edit,
    callback: () => router.visit(route(ApplicationInertia.Edit, { application: props.application.guid })),
  },
  ...(showSubmit(ApplicationPages.SubmitToHub) && {
    [ApplicationActions.SubmitToHub]: {
      label: ApplicationPages.SubmitToHub,
      route: ApplicationInertia.SubmitToHub,
      callback: () =>
        router.put(
          route(ApplicationInertia.SubmitToHub, { application: props.application.guid, lenderSubmission: false })
        ),
    },
  }),
  ...(showSubmit(ApplicationPages.SubmitToLender) && {
    [ApplicationActions.SubmitToLender]: {
      label: ApplicationPages.SubmitToLender,
      route: ApplicationInertia.SubmitToLender,
      callback: () =>
        router.put(
          route(ApplicationInertia.SubmitToLender, { application: props.application.guid, lenderSubmission: false })
        ),
    },
  }),
};

async function handleSubmit() {
  if (await v.value.$validate()) {
    useForm(form).submit(
      'put',
      route(ApplicationInertia.Invite, {
        application: props.application.guid,
      }),
      {
        onSuccess: () => {
          showInviteModal.value = false;
        },
      }
    );
  }
}

async function handleStatusSubmit() {
  if (await statusV.value.$validate()) {
    useForm(statusForm).submit(
      'post',
      route(ApplicationInertia.Status, {
        application: props.application.guid,
      }),
      {
        onSuccess: () => {
          showStatusModal.value = false;
        },
      }
    );
  }
}

onMounted(async () => {
  const response = await getApplicationStatuses();
  statusMap.value = response;
});
</script>

<template>
  <div id="applicationActions" class="flex items-center justify-end">
    <Button
      v-for="action in Object.keys(ApplicationActionMap)"
      :key="action"
      :id="action"
      class="!mx-1"
      :label="ApplicationActionMap[action]?.label"
      @click="ApplicationActionMap[action]?.callback"
      :disabled="ApplicationActionMap[action]?.disabled"
    />
  </div>

  <Dialog v-model:visible="showStatusModal" modal class="!m-0 w-4/12 bg-white !p-0" :pt="{ footer: { class: '!p-0' } }">
    <template #header>
      <p class="mr-10 text-3xl font-bold">Edit Status</p>
    </template>
    <div class="flex w-full grow flex-col">
      <div class="my-4">
        <p class="text-lg font-bold">Status</p>
        <Dropdown
          v-model="statusForm.status"
          class="w-full"
          :class="[statusV.status.$errors.length && 'p-invalid']"
          :options="statusOptions"
          @change="statusForm.stage = '' as TypeOfNodifiEnumValuesApplicationStage"
          option-label="value"
          option-value="id"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{
          statusV.status.$errors[0]?.$message || '&nbsp;'
        }}</small>
      </div>
      <div class="my-4">
        <p class="text-lg font-bold">Stage</p>
        <Dropdown
          v-model="statusForm.stage"
          class="w-full"
          :class="[statusV.stage.$errors.length && 'p-invalid']"
          :options="stageOptions"
          option-label="value"
          option-value="id"
        />
        <small class="p-error" id="stageError">{{ statusV.stage.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
    </div>
    <template #footer>
      <Divider unstyled />
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button class="!w-32" label="Cancel" outlined @click="() => (showStatusModal = false)" />
        <Button class="!w-32" label="Submit" @click="handleStatusSubmit" />
      </div>
    </template>
  </Dialog>

  <Dialog v-model:visible="showInviteModal" modal class="!m-0 w-auto bg-white !p-0" :pt="{ footer: { class: '!p-0' } }">
    <template #header>
      <p class="mr-10 text-3xl font-bold">Invite Applicant to Edit</p>
    </template>
    <div class="flex w-full grow flex-col">
      <div class="my-4">
        <p class="text-lg font-bold">Email</p>
        <InputText
          v-model="form.email"
          id="inviteApplicantEmail"
          type="text"
          @blur="v.email.$touch()"
          class="w-full"
          :class="[v.email.$errors.length && 'p-invalid']"
          placeholder="Email Address"
        />
        <small class="p-error" id="inviteApplicantEmailError">{{ v.email.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
    </div>
    <template #footer>
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button class="!w-32" label="Cancel" outlined @click="() => (showInviteModal = false)" />
        <Button class="!w-32" label="Submit" @click="handleSubmit" /></div
    ></template>
  </Dialog>
</template>
