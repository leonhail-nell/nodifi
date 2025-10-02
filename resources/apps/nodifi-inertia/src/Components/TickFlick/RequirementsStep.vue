<script setup lang="ts">
  import { RadioButtonSelection } from '@/Components';
  import { OwnerAssignment } from '@/Components/Common';
  import type { Group, TickFlickLoanTypeOption, User } from '@/Types';
  import {
    NodifiEnumValuesAppLoanType,
    NodifiEnumValuesApplicationType,
    NodifiEnumValuesLoanType,
  } from '@nodifi/types';
  import Checkbox from 'primevue/checkbox';

  export type Acknowledgement = {
    id: string;
    value: boolean;
    label: string;
  };

  const props = defineProps<{
    selectedUser?: User;
    selectedGroup?: Group;
    selectedLoanType?: TickFlickLoanTypeOption;
    isBusinessUse: boolean;
    businessUseConfirmation: boolean;
    acknowledgements: Acknowledgement[];
    acceptedAcknowledgements: Acknowledgement[];
  }>();

  const loanTypes: TickFlickLoanTypeOption[] = [
    {
      id: NodifiEnumValuesAppLoanType.CommercialAsset,
      value: NodifiEnumValuesAppLoanType.CommercialAsset,
      loanType: NodifiEnumValuesLoanType.AssetFinance,
      applicationType: NodifiEnumValuesApplicationType.CommercialSoleTrader,
    },
    {
      id: NodifiEnumValuesAppLoanType.BusinessFunding,
      value: NodifiEnumValuesAppLoanType.BusinessFunding,
      loanType: NodifiEnumValuesLoanType.Unsecured,
      applicationType: NodifiEnumValuesApplicationType.CommercialSoleTrader,
    },
    {
      id: NodifiEnumValuesAppLoanType.ConsumerAsset,
      value: NodifiEnumValuesAppLoanType.ConsumerAsset,
      loanType: NodifiEnumValuesLoanType.AssetFinance,
      applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
    },
    {
      id: NodifiEnumValuesAppLoanType.PersonalLoan,
      value: NodifiEnumValuesAppLoanType.PersonalLoan,
      loanType: NodifiEnumValuesLoanType.Unsecured,
      applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
    },
  ];

  const emits = defineEmits<{
    (e: 'update:acceptedAcknowledgements', value: Acknowledgement[]): void;
    (e: 'update:selectedLoanType', option: TickFlickLoanTypeOption): void;
    (e: 'update:selectedGroup', group?: Group): void;
    (e: 'update:selectedUser', user?: User): void;
    (e: 'update:businessUseConfirmation', value: boolean): void;
  }>();

  function handleUpdateAcknowledgement(event: Acknowledgement) {
    if (props.acceptedAcknowledgements.includes(event)) {
      emits(
        'update:acceptedAcknowledgements',
        props.acceptedAcknowledgements.filter((r) => r.id !== event.id)
      );
    } else {
      emits('update:acceptedAcknowledgements', [...props.acceptedAcknowledgements, event]);
    }
  }

  function handleChangeLoanType(value: string | boolean) {
    const loanType = loanTypes.find((option) => option.value === value);

    if (!loanType) return;

    if (
      loanType.applicationType === NodifiEnumValuesApplicationType.ConsumerIndividual ||
      loanType.applicationType === NodifiEnumValuesApplicationType.ConsumerJoint ||
      loanType.applicationType === NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse
    ) {
      emits('update:businessUseConfirmation', false);
    }

    emits('update:selectedLoanType', loanType);
  }
</script>

<template>
  <div class="flex flex-col space-y-9">
    <div>
      <OwnerAssignment
        :selected-group="selectedGroup"
        :selected-user="selectedUser"
        @update:selected-user="emits('update:selectedUser', $event)"
        @update:selected-group="emits('update:selectedGroup', $event)"
      />
    </div>
    <div>
      <div class="text-xl font-semibold text-neutral-800">Loan Type</div>
      <div class="mt-3 grid grid-cols-1 gap-x-5 gap-y-3 md:grid-cols-2">
        <RadioButtonSelection
          v-for="option in loanTypes"
          :key="String(option.id)"
          class="min-h-12 min-w-80"
          :model-value="selectedLoanType?.value"
          :value="option.value"
          :display="option.value"
          @update:model-value="handleChangeLoanType"
        />
      </div>
      <div
        class="mt-5 flex"
        v-if="isBusinessUse"
      >
        <Checkbox
          class="confirmBusinessUse"
          id="confirmBusinessUseCheckBox"
          input-id="confirmBusinessUse"
          :model-value="businessUseConfirmation"
          @update:model-value="emits('update:businessUseConfirmation', $event)"
          :binary="true"
        />
        <label
          for="confirmBusinessUse"
          class="ml-2 cursor-pointer leading-6"
        >
          I confirm that the asset being purchased is for more than 50% business use
        </label>
      </div>
    </div>
    <div>
      <div class="text-xl font-semibold text-neutral-800">Acknowledgement</div>
      <div class="mt-2 text-sm font-semibold text-neutral-800">
        Please answer the following questions to proceed with the Tick n Flick process
      </div>
      <div class="my-4 flex flex-col">
        <div
          v-for="acknowledgement of acknowledgements"
          :key="acknowledgement.id"
          class="flex py-2"
        >
          <Checkbox
            class="mr-2"
            :id="`${acknowledgement.id}CheckBox`"
            :input-id="String(acknowledgement.id)"
            @change="() => handleUpdateAcknowledgement(acknowledgement)"
            v-model="acknowledgement.value"
            :binary="true"
            :pt="{
              input: {
                class: 'w-6',
              },
            }"
          />
          <label
            :for="String(acknowledgement.id)"
            class="cursor-pointer leading-6"
          >
            {{ acknowledgement.label }}
          </label>
        </div>
      </div>
    </div>
  </div>
</template>
