<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { ApplicationActions, ApplicationInertia, ApplicationPages } from '@/Constants';
import { NodifiEnumValuesApplicationStatus, NodifiEnumValuesApplicationTarget } from '@/Types';
import { router, useForm } from '@inertiajs/vue3';
import useVuelidate from '@vuelidate/core';
import { email, helpers, required } from '@vuelidate/validators';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import Divider from 'primevue/divider';
import InputText from 'primevue/inputtext';
import { reactive, ref } from 'vue';

interface ButtonProps {
  label: string;
  route: string;
  callback: () => void;
  disabled?: boolean;
}

const props = defineProps<{
  application: App.Data.Applications.ApplicationData;
}>();

const { user } = useSharedData();

const form = reactive({
  email: '',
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

const showInviteModal = ref(false);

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
      <Divider unstyled />
      <div class="flex w-full items-center justify-between p-6 pt-0">
        <Button label="Cancel" outlined @click="() => (showInviteModal = false)" />
        <Button label="Submit" @click="handleSubmit" /></div
    ></template>
  </Dialog>
</template>
