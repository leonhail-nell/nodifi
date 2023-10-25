<script setup lang="ts">
import type {
  TypeOfEnumsAuState,
  TypeOfNodifiServiceabilityEnumRelationshipStatus,
  TypeOfNodifiServiceabilityEnumResidentialStatus,
} from '@/Types';
import { MinusIcon, PlusIcon } from '@heroicons/vue/24/outline';
import Dropdown from 'primevue/dropdown';
import InputNumber from 'primevue/inputnumber';
import SelectButton from 'primevue/selectbutton';

import {
  EnumsAuState,
  NodifiServiceabilityEnumRelationshipStatus,
  NodifiServiceabilityEnumResidentialStatus,
} from '@/Types/enums';

defineProps<{
  applicants: number | null;
  relationshipStatus: TypeOfNodifiServiceabilityEnumRelationshipStatus;
  dependantCount: number | null;
  residentialStatus: TypeOfNodifiServiceabilityEnumResidentialStatus;
  state: TypeOfEnumsAuState;
}>();

const emits = defineEmits<{
  (e: 'update:applicants', value: number | null): void;
  (e: 'update:relationshipStatus', value: TypeOfNodifiServiceabilityEnumRelationshipStatus): void;
  (e: 'update:dependantCount', value: number | null): void;
  (e: 'update:residentialStatus', value: TypeOfNodifiServiceabilityEnumResidentialStatus): void;
  (e: 'update:state', value: TypeOfEnumsAuState): void;
}>();

const RelationshipStatusOptions = Object.values(NodifiServiceabilityEnumRelationshipStatus);
const ResidentialStatusOptions = Object.values(NodifiServiceabilityEnumResidentialStatus);
const StateOptions = Object.values(EnumsAuState);
</script>

<template>
  <div class="block">
    <h3 class="mb-4 mt-6 break-words text-2xl font-semibold leading-7 tracking-tight text-gray-900">
      Application Information
    </h3>

    <label class="text-base font-semibold leading-normal tracking-tight text-gray-900">Number of Applicants</label>
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">How many applicants will be on the new loan.</p>
    <SelectButton
      id="applicantsField"
      :model-value="applicants"
      @update:model-value="emits('update:applicants', $event)"
      :options="[1, 2]"
      :pt="{
        button: () => ({
          class: '!w-1/2',
        }),
      }"
      unselectable
      :allow-empty="false"
    />

    <label class="mt-4 block text-sm font-semibold leading-normal tracking-tight text-gray-900"
      >Relationship Status</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">The relationship status of the applicant(s).</p>
    <SelectButton
      id="relationshipStatusField"
      :model-value="relationshipStatus"
      @update:model-value="emits('update:relationshipStatus', $event)"
      :options="RelationshipStatusOptions"
      :pt="{
        button: () => ({
          class: '!w-1/2',
        }),
      }"
      unselectable
      :allow-empty="false"
    />

    <label class="mt-4 block text-sm font-semibold leading-normal tracking-tight text-gray-900"
      >Number of Dependants</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      The number of individuals such as another family member who relies on the applicant(s) for financial support.
    </p>
    <InputNumber
      id="dependantCountField"
      :model-value="dependantCount"
      :min="0"
      @update:model-value="emits('update:dependantCount', $event)"
      show-buttons
      button-layout="horizontal"
      :pt="{
        incrementButton: () => ({
          class: '!bg-transparent hover:!bg-transparent',
        }),
        decrementButton: () => ({
          class: '!bg-transparent hover:!bg-transparent',
        }),
      }"
    >
      <template #incrementbuttonicon>
        <PlusIcon class="w-6 text-green-600" />
      </template>
      <template #decrementbuttonicon>
        <MinusIcon class="w-6 text-green-600" />
      </template>
    </InputNumber>

    <label class="mt-4 block text-sm font-semibold leading-normal tracking-tight text-gray-900"
      >Residential Status</label
    >
    <p class="mb-2 text-sm leading-normal tracking-tight text-gray-600">
      The current living situation for the applicant(s).
    </p>

    <Dropdown
      id="residentialStatusField"
      :model-value="residentialStatus"
      :options="ResidentialStatusOptions"
      @update:model-value="emits('update:residentialStatus', $event)"
      class="w-full"
    />
    <label class="mb-2 mt-4 block text-sm font-semibold leading-normal tracking-tight text-gray-900">State</label>

    <Dropdown
      id="stateField"
      :model-value="state"
      @update:model-value="emits('update:state', $event)"
      :options="StateOptions"
      class="w-full"
    />
  </div>
</template>
