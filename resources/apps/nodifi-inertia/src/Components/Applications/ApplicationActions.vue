<script setup lang="ts">
  import { useHttp } from '@/Composables';
  import { ApplicationActions, ApplicationInertia, ApplicationPages } from '@/Constants';
  import { router, useForm } from '@inertiajs/vue3';
  import { NodifiEnumValuesApplicationStatus, type TypeOfNodifiEnumValuesApplicationStage } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { email, helpers, required } from '@vuelidate/validators';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import Dialog from 'primevue/dialog';
  import Divider from 'primevue/divider';
  import Dropdown from 'primevue/dropdown';
  import InputText from 'primevue/inputtext';
  import SplitButton from 'primevue/splitbutton';
  import { useToast } from 'primevue/usetoast';
  import { computed, onMounted, reactive, ref, watch } from 'vue';

  interface ButtonProps {
    label: string;
    route: string;
    callback: () => void;
    disabled?: boolean;
    loading?: boolean;
    tooltip?: string;
  }

  const toast = useToast();

  const props = defineProps<{
    application: App.Data.Applications.ApplicationData & {
      loan?: App.Data.Applications.LoanData;
      people: Array<App.Data.Applications.PersonData>;
    };
  }>();

  const DEFAULT_INDEX = 0;
  const SUCCESS_STATUS = 200;
  const CREATED_STATUS = 201;
  const VALID_CREDIT_LICENSE = 'Valid credit license details';

  const statusMap = ref();
  const showInviteModal = ref(false);
  const sendingInvite = ref(false);
  const showStatusModal = ref(false);
  const showSendPrivacyModal = ref(false);
  const sendingPrivacy = ref(false);
  const showPrintApplicationModal = ref(false);
  const statusOptions = ref([
    { id: NodifiEnumValuesApplicationStatus.Draft, value: 'Draft' },
    { id: NodifiEnumValuesApplicationStatus.Review, value: 'Review' },
    { id: NodifiEnumValuesApplicationStatus.Submitted, value: 'Submitted' },
    { id: NodifiEnumValuesApplicationStatus.Approved, value: 'Approved' },
    { id: NodifiEnumValuesApplicationStatus.Committed, value: 'Committed' },
    { id: NodifiEnumValuesApplicationStatus.ClosedLost, value: 'Closed - Lost' },
    { id: NodifiEnumValuesApplicationStatus.ClosedWon, value: 'Closed - Won' },
  ]);
  const selectedPersonId = ref(props.application.people?.[DEFAULT_INDEX]?.id);

  const { getApplicationStatuses, getLenderFlow, getApplicationPrivacy, sendPrivacyDisclosure, printApplication } =
    useHttp();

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

  const selectedPersonData = computed(() => {
    return props.application.people.find((p) => p.id === selectedPersonId.value);
  });

  const ApplicationActionMap: Record<string, ButtonProps> = reactive({
    [ApplicationActions.SubmitToLender]: {
      label: ApplicationPages.SubmitToLender,
      route: ApplicationInertia.SubmitToLender,
      callback: () => {},
      disabled: true,
      loading: true,
    },
    [ApplicationActions.Edit]: {
      label: ApplicationPages.Edit,
      route: ApplicationInertia.Edit,
      callback: () => router.visit(route(ApplicationInertia.Edit, { application: props.application.guid })),
    },
  });

  const ApplicationMoreActionsMap = ref([
    {
      label: ApplicationPages.Invite,
      command: () => (showInviteModal.value = true),
    },
    {
      label: props.application.isCommercial ? ApplicationPages.SendPrivacyCommercial : ApplicationPages.SendPrivacy,
      disabled: true,
      command: () => (showSendPrivacyModal.value = true),
    },
    {
      label: ApplicationPages.Status,
      command: () => (showStatusModal.value = true),
    },
    {
      label: ApplicationPages.PrintApplication,
      command: () => (showPrintApplicationModal.value = true),
    },
  ]);

  async function handleSubmit() {
    if (await v.value.$validate()) {
      sendingInvite.value = true;
      useForm(form).submit(
        'put',
        route(ApplicationInertia.Invite, {
          application: props.application.guid,
        }),
        {
          onSuccess: () => {
            showInviteModal.value = false;
            sendingInvite.value = false;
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

  async function handlePrivacySubmit() {
    sendingPrivacy.value = true;

    const privacy = await sendPrivacyDisclosure(props.application.guid, selectedPersonId.value ?? '', {
      first_name: selectedPersonData?.value?.firstname,
      last_name: selectedPersonData?.value?.lastname,
      email: selectedPersonData?.value?.email,
      phone: selectedPersonData?.value?.mobileNumber,
    });

    const privacySent = privacy?.status === SUCCESS_STATUS || privacy?.status === CREATED_STATUS;

    toast.add({
      severity: privacySent ? 'success' : 'error',
      summary: privacySent ? 'Privacy Sent' : 'Unable to generate Privacy',
      detail: privacySent ? `To: ${selectedPersonData?.value?.fullname}` : 'Please contact your account manager',
      life: 3000,
    });

    showSendPrivacyModal.value = false;
    sendingPrivacy.value = false;
  }

  async function handlePrintApplication() {
    const response = await printApplication({
      data: {
        'application-id': props.application.id,
        file: 'application-pdf',
      },
    });

    if (response.status === SUCCESS_STATUS) {
      window.open(response.data['file-url'], '_blank');
    }

    showPrintApplicationModal.value = false;
  }

  async function toggleLenderSubmitButton() {
    if (
      ApplicationActionMap[ApplicationActions.SubmitToLender]?.loading &&
      ApplicationActionMap[ApplicationActions.SubmitToLender]?.disabled
    ) {
      ApplicationActionMap[ApplicationActions.SubmitToLender]!.loading = true;
      ApplicationActionMap[ApplicationActions.SubmitToLender]!.disabled = true;
    }

    const lenderFlow = await getLenderFlow(props.application.guid);

    ApplicationActionMap[ApplicationActions.SubmitToLender] = {
      label: ApplicationPages.SubmitToLender,
      route: ApplicationInertia.SubmitToLender,
      callback: () =>
        router.visit(
          route(ApplicationInertia.SubmitToLender, {
            application: props.application.guid,
          })
        ),
      disabled: !lenderFlow?.flow,
      tooltip: !lenderFlow?.flow ? 'Please input credentials into user settings to use this integration' : undefined,
    };
  }

  watch(
    () => props.application?.loan?.lender,
    async () => await toggleLenderSubmitButton()
  );

  onMounted(async () => {
    const response = await getApplicationStatuses();
    statusMap.value = response;

    const privacy = await getApplicationPrivacy(props.application.guid);

    ApplicationMoreActionsMap.value = ApplicationMoreActionsMap.value.map((action) => {
      if (action.label === ApplicationPages.SendPrivacy) {
        return {
          label: ApplicationPages.SendPrivacy,
          disabled: !(privacy?.message === VALID_CREDIT_LICENSE),
          command: () => (showSendPrivacyModal.value = true),
        };
      }

      if (action.label === ApplicationPages.SendPrivacyCommercial) {
        return {
          label: ApplicationPages.SendPrivacyCommercial,
          disabled: !(privacy?.message === VALID_CREDIT_LICENSE),
          command: () => (showSendPrivacyModal.value = true),
        };
      }
      return action;
    });

    await toggleLenderSubmitButton();
  });
</script>

<template>
  <div
    id="applicationActions"
    class="flex items-center justify-end"
  >
    <template
      v-for="action in Object.keys(ApplicationActionMap)"
      :key="action"
    >
      <div v-tooltip.bottom="ApplicationActionMap[action]?.tooltip">
        <Button
          :id="action"
          class="!mx-1"
          :label="ApplicationActionMap[action]?.label"
          @click="ApplicationActionMap[action]?.callback"
          :disabled="ApplicationActionMap[action]?.disabled"
          :loading="ApplicationActionMap[action]?.loading"
        />
      </div>
    </template>
    <SplitButton
      label="More"
      :model="ApplicationMoreActionsMap"
      class="!mx-1"
    />
  </div>

  <Dialog
    v-model:visible="showStatusModal"
    modal
    class="!m-0 w-4/12 bg-white !p-0"
    :pt="{ footer: { class: '!p-0' } }"
  >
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
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ statusV.status.$errors[0]?.$message || '&nbsp;' }}</small
        >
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
        <small
          class="p-error"
          id="stageError"
          >{{ statusV.stage.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>
    <template #footer>
      <Divider unstyled />
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button
          class="!w-32"
          label="Cancel"
          outlined
          @click="() => (showStatusModal = false)"
        />
        <Button
          class="!w-32"
          label="Submit"
          @click="handleStatusSubmit"
        />
      </div>
    </template>
  </Dialog>

  <Dialog
    v-model:visible="showInviteModal"
    modal
    class="!m-0 w-auto bg-white !p-0"
    :pt="{ footer: { class: '!p-0' } }"
  >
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
        <small
          class="p-error"
          id="inviteApplicantEmailError"
          >{{ v.email.$errors[0]?.$message || '&nbsp;' }}</small
        >
      </div>
    </div>
    <template #footer>
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button
          class="!w-32"
          label="Cancel"
          outlined
          @click="() => (showInviteModal = false)"
        />
        <Button
          class="!w-32"
          label="Submit"
          @click="handleSubmit"
          :disabled="sendingInvite"
          :loading="sendingInvite"
        />
      </div>
    </template>
  </Dialog>

  <Dialog
    v-model:visible="showSendPrivacyModal"
    modal
    class="!m-0 w-4/12 bg-white !p-0"
    :pt="{ footer: { class: '!p-0' } }"
  >
    <template #header>
      <p class="mr-10 text-2xl font-bold">
        {{ application.loan?.financeForBusiness ? 'Send Privacy Policy' : 'Send Privacy and Credit Guide & Quote' }}
      </p>
    </template>
    <div class="flex w-full grow flex-col">
      <div class="my-4">
        <p class="text-lg font-bold">Select Person</p>
        <Dropdown
          v-model="selectedPersonId"
          class="w-full"
          :options="application.people"
          option-label="fullname"
          option-value="id"
        />
      </div>
    </div>
    <template #footer>
      <Divider unstyled />
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button
          class="!w-32"
          label="Cancel"
          outlined
          @click="() => (showSendPrivacyModal = false)"
        />
        <Button
          class="!w-32"
          label="Submit"
          @click="handlePrivacySubmit"
          :disabled="sendingPrivacy"
          :loading="sendingPrivacy"
        />
      </div>
    </template>
  </Dialog>

  <Dialog
    v-model:visible="showPrintApplicationModal"
    modal
    class="!m-0 w-auto bg-white !p-0"
    :pt="{ footer: { class: '!p-0' } }"
  >
    <template #header>
      <p class="mr-10 text-3xl font-bold">Print</p>
    </template>
    <div class="flex w-full grow flex-col">
      <p class="text-lg">Are you sure you want to print this application?</p>
    </div>
    <template #footer>
      <div class="flex w-full items-center justify-end p-4 pb-6 pt-0">
        <Button
          class="!w-32"
          label="Cancel"
          outlined
          @click="() => (showPrintApplicationModal = false)"
        />
        <Button
          class="!w-32"
          label="Print"
          @click="handlePrintApplication"
        />
      </div>
    </template>
  </Dialog>
</template>
