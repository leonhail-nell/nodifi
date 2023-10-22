<script setup lang="ts">
import FlexAppIFrame from '@/Components/Common/FlexAppIFrame.vue';
import { CreateApplicationOwnerAssignment, CreateApplicationSelector } from '@/Components/CreateApplication';
import { type Option } from '@/Components/CreateApplication/CreateApplicationSelector.vue';
import { useSharedData } from '@/Composables';
import { BusinessApplicantType, ConsumerApplicantType, loanTypes } from '@/Constants/Applications/createApplication';
import { NodifiEnumValuesAppLoanType } from '@/Types';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import { computed, ref } from 'vue';

defineProps<{
  application: App.Data.Applications.ApplicationData;
  nodifiCloudAccessToken: string;
}>();

const { user } = useSharedData();
const selectedLoanType = ref<Option>();
const selectedApplicantType = ref<Option>();
const confirmBusinessUse = ref(false);
const selectedUser = ref<App.Data.UserData | App.Data.UserListData | undefined>();
const selectedGroup = ref<App.Data.Groups.GroupData | App.Data.Groups.GroupListData | undefined>();

const isBusinessUse = computed(() => {
  return selectedLoanType.value?.value === NodifiEnumValuesAppLoanType.CommercialAsset ||
    selectedLoanType.value?.value === NodifiEnumValuesAppLoanType.BusinessFunding
    ? true
    : false;
});

const applicantTypes = computed(() => {
  switch (isBusinessUse.value) {
    case true:
      return BusinessApplicantType;
    case false:
      return ConsumerApplicantType;
    default:
      return [];
  }
});

const createApplicationDisabled = computed(
  () =>
    (isBusinessUse.value && !confirmBusinessUse.value) ||
    !selectedUser.value ||
    !selectedGroup.value ||
    !selectedLoanType.value ||
    !selectedApplicantType.value
);

function onSelectLoanType(loanType: Option | undefined) {
  selectedLoanType.value = loanType;
  selectedApplicantType.value = undefined;
  confirmBusinessUse.value = false;
}

function onSelectApplicantType(loanType: Option | undefined) {
  selectedApplicantType.value = loanType;
}

const form = useForm({});

function handleSubmit() {
  form
    .transform(() => ({
      group_id: selectedGroup.value?.id,
      owner_user_id: selectedUser.value?.id,
      template: selectedApplicantType.value?.value,
    }))
    .submit('post', route('inertia.applications.store'));
}
</script>

<template>
  <div class="h-full">
    <Head title="Create Application" />

    <div class="mx-auto mt-6 w-[620px] p-6" v-if="!application.guid">
      <div class="text-4xl font-bold text-neutral-800">New Application</div>
      <div class="mt-9 flex flex-col space-y-9">
        <div>
          <CreateApplicationOwnerAssignment
            @selected-user="selectedUser = $event"
            @selected-group="selectedGroup = $event"
          />
        </div>
        <div>
          <div class="text-xl font-semibold text-neutral-800">Loan Type</div>
          <CreateApplicationSelector
            class="mt-4"
            :model-value="selectedLoanType"
            :disabled="false"
            :options="loanTypes(user)"
            @on-changed="onSelectLoanType($event)"
          ></CreateApplicationSelector>
        </div>
        <div v-if="selectedLoanType">
          <div class="text-xl font-semibold text-neutral-800">Applicant Type</div>
          <div class="my-4 flex" v-if="isBusinessUse">
            <Checkbox
              class="confirmBusinessUse"
              input-id="confirmBusinessUse"
              v-model="confirmBusinessUse"
              :binary="true"
            />
            <label for="confirmBusinessUse" class="ml-2 cursor-pointer leading-6">
              I confirm that the asset being purchased is for more than 50% business use
            </label>
          </div>
          <CreateApplicationSelector
            class="mt-7"
            :model-value="selectedApplicantType"
            :disabled="isBusinessUse && !confirmBusinessUse"
            :options="applicantTypes"
            @on-changed="onSelectApplicantType($event)"
          ></CreateApplicationSelector>
        </div>
        <div class="flex justify-end pb-6">
          <Button
            id="createApplication"
            size="small"
            class="!font-bold"
            @click="handleSubmit"
            :disabled="createApplicationDisabled"
            >Create Application</Button
          >
        </div>
      </div>
    </div>
    <div class="h-full" v-if="application.guid">
      <FlexAppIFrame :token="nodifiCloudAccessToken" :source="`/applications/b2b-landing?app=${application.guid}`" />
    </div>
  </div>
</template>
