<script setup lang="ts">
  import { Title } from '@/Components';
  import { validMobile } from '@/Rules';
  import { type Option } from '@/Types';
  import { Head, router, useForm } from '@inertiajs/vue3';
  import { NodifiEnumKindsPart, NodifiEnumValuesApplicationType } from '@nodifi/types';
  import useVuelidate from '@vuelidate/core';
  import { email, helpers, required } from '@vuelidate/validators';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';
  import Dropdown from 'primevue/dropdown';
  import InputText from 'primevue/inputtext';
  import { computed, reactive, ref } from 'vue';

  const props = defineProps<{
    scenario: App.Data.Scenarios.ScenarioData;
  }>();

  const consumerApplicationTypeOptions = ref<Option[]>([
    { id: NodifiEnumValuesApplicationType.ConsumerIndividual, value: 'Individual' },
    { id: NodifiEnumValuesApplicationType.ConsumerJoint, value: 'Joint' },
  ]);

  const commercialApplicationTypeOptions = ref<Option[]>([
    { id: NodifiEnumValuesApplicationType.CommercialCompany, value: 'Company' },
    { id: NodifiEnumValuesApplicationType.CommercialPartnership, value: 'Partnership' },
    { id: NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee, value: 'Company Trust' },
    { id: NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee, value: 'Individual Trust' },
    { id: NodifiEnumValuesApplicationType.CommercialSoleTrader, value: 'Sole Trader' },
    { id: NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage, value: 'Chattel Mortgage' },
  ]);

  const applicationTypeOptions = computed(() =>
    props.scenario.financeForBusinessPurposes
      ? commercialApplicationTypeOptions.value
      : consumerApplicationTypeOptions.value
  );

  const personTypeOptions = ref<Option[]>([
    { id: NodifiEnumKindsPart.Director, value: 'Director' },
    { id: NodifiEnumKindsPart.BeneficialOwner, value: 'Beneficial Owner' },
  ]);

  const form = reactive({
    application_type: applicationTypeOptions.value[0]?.id,
    first_name: '',
    last_name: '',
    email: '',
    mobile: '',
    person_part_kind: personTypeOptions.value[0]?.id,
  });

  const isCompanyApplicationTypeSelected = computed(
    () =>
      form.application_type === NodifiEnumValuesApplicationType.CommercialCompany ||
      form.application_type === NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee
  );

  const v = useVuelidate(
    {
      first_name: { required: helpers.withMessage('Please enter a first name.', required) },
      last_name: { required: helpers.withMessage('Please enter a last name.', required) },
      application_type: {},
      email: {
        required: helpers.withMessage('Please enter an email address.', required),
        email: helpers.withMessage('Please enter a valid email address.', email),
      },
      mobile: {
        required: helpers.withMessage('Please enter a mobile number.', required),
        validMobile: helpers.withMessage('Please enter a valid mobile number.', validMobile),
      },
      person_part_kind: {},
    },
    form
  );

  function onReturnToMyApps() {
    router.visit(route('inertia.scenarios.index'));
  }

  async function onConvertToApplication() {
    if (await v.value.$validate()) {
      useForm(form).submit(
        'put',
        route('inertia.scenarios.convert.update', {
          application: props.scenario.guid,
        })
      );
    }
  }
</script>

<template>
  <Head title="Convert to Application" />

  <Title
    page="Convert Scenario"
    :sub-page="scenario.name"
  />

  <div class="mt-6 w-full max-w-5xl rounded-xl border border-gray-100 bg-white shadow-sm">
    <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">
      <div class="col-span-1">
        <label
          class="font-medium"
          for="convertScenarioApplicationType"
          >Application Type</label
        >
        <div class="mt-2">
          <Dropdown
            class="w-full"
            v-model="form.application_type"
            :options="applicationTypeOptions"
            option-label="value"
            option-value="id"
            @blur="v.application_type.$touch()"
            id="convertScenarioApplicationType"
          />
          <small
            class="p-error"
            id="convertScenarioApplicationTypeError"
            >{{ v.application_type.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>

      <div class="col-span-1 hidden md:block"></div>

      <div class="col-span-1">
        <label
          class="font-medium"
          for="convertScenarioFirstName"
          >First Name</label
        >
        <div class="mt-2">
          <InputText
            v-model="form.first_name"
            class="w-full"
            :class="[v.first_name.$errors.length && 'p-invalid']"
            id="convertScenarioFirstName"
            type="text"
            @blur="v.first_name.$touch()"
          />
          <small
            class="p-error"
            id="convertScenarioFirstNameError"
            >{{ v.first_name.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>

      <div class="col-span-1">
        <label
          class="font-medium"
          for="convertScenarioLastName"
          >Last Name</label
        >
        <div class="mt-2">
          <InputText
            v-model="form.last_name"
            class="w-full"
            :class="[v.last_name.$errors.length && 'p-invalid']"
            id="convertScenarioLastName"
            type="text"
            @blur="v.last_name.$touch()"
          />
          <small
            class="p-error"
            id="convertScenarioLastNameError"
            >{{ v.last_name.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>

      <div class="col-span-1">
        <label
          class="font-medium"
          for="convertScenarioEmail"
          >Email</label
        >
        <div class="mt-2">
          <InputText
            v-model="form.email"
            class="w-full"
            :class="[v.email.$errors.length && 'p-invalid']"
            id="convertScenarioEmail"
            type="text"
            @blur="v.email.$touch()"
          />
          <small
            class="p-error"
            id="convertScenarioEmailError"
            >{{ v.email.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>

      <div class="col-span-1">
        <label
          class="font-medium"
          for="convertScenarioMobile"
          >Mobile</label
        >
        <div class="mt-2">
          <InputText
            v-model="form.mobile"
            class="w-full"
            :class="[v.mobile.$errors.length && 'p-invalid']"
            id="convertScenarioMobile"
            type="text"
            @blur="v.mobile.$touch()"
          />
          <small
            class="p-error"
            id="convertScenarioMobileError"
            >{{ v.mobile.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>

      <div
        class="col-span-1"
        v-if="scenario.financeForBusinessPurposes && isCompanyApplicationTypeSelected"
      >
        <label
          class="font-medium"
          for="convertScenarioPersonType"
          >Person Type</label
        >
        <div class="mt-2">
          <Dropdown
            class="w-full"
            v-model="form.person_part_kind"
            :options="personTypeOptions"
            option-label="value"
            option-value="id"
            @blur="v.person_part_kind.$touch()"
            id="convertScenarioPersonType"
          />
          <small
            class="p-error"
            id="convertScenarioPersonTypeError"
            >{{ v.person_part_kind.$errors[0]?.$message || '&nbsp;' }}</small
          >
        </div>
      </div>
    </div>

    <div class="flex items-end justify-between gap-x-2 rounded-b-xl bg-primary-100 p-6">
      <Button
        @click="onReturnToMyApps"
        id="convertScenarioGoBack"
        outlined
        label="Return to MyApps"
      />
      <Button
        @click="onConvertToApplication"
        id="convertScenarioSubmit"
        label="Convert to Application"
      />
    </div>
  </div>
</template>
