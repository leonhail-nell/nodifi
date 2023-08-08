<script setup lang="ts" generic="T">
import type { ConditionType, Option, SaleTypeType } from '@/Types/MyLeadGenerator/';
import { AssetType, Condition, IconList, SaleType, StepNames } from '@/Types/MyLeadGenerator/';
import { RadioGroup, RadioGroupOption } from '@headlessui/vue';
import useVuelidate from '@vuelidate/core';
import { between, helpers, required, requiredIf } from '@vuelidate/validators';
import Dropdown from 'primevue/dropdown';
import InputMask from 'primevue/inputmask';
import InputNumber from 'primevue/inputnumber';
import Slider from 'primevue/slider';
import { computed, ref } from 'vue';
import Icon from './Icon.vue';

defineProps<{
  title: string;
}>();

const assetTypes: Option[] = [
  {
    label: AssetType.Car,
    icon: IconList.car,
  },
  {
    label: AssetType.Bike,
    icon: IconList.bike,
  },
  {
    label: AssetType.Boat,
    icon: IconList.boat,
  },
  {
    label: AssetType.Caravan,
    icon: IconList.caravan,
  },
];
const conditionOptions = Object.values(Condition);
const vendorTypeOptions = Object.values(SaleType);
const assetSubTypeRequired = computed(() =>
  ([AssetType.Bike, AssetType.Boat, AssetType.Caravan] as string[]).includes(assetType.value?.label ?? '')
);
const assetSubTypeOptions = ref<Option[]>([]);
const loanAmount = ref<number | null>(null);
const assetType = ref<Option>();
const assetSubType = ref<Option>();
const assetCondition = ref<ConditionType>();
const vendorType = ref<SaleTypeType>();
const loanTerm = ref<number>(5);
const assetYear = ref<string>();

const rules = {
  assetType: { required: helpers.withMessage('Please select an asset type.', required) },
  assetSubType: {
    requiredIf: helpers.withMessage('Please select an asset subtype.', requiredIf(assetSubTypeRequired)),
  },
  loanAmount: {
    required: helpers.withMessage('Please enter a loan amount.', required),
    between: helpers.withMessage('Please enter a loan amount between 5,000 and 10,000,000.', between(500, 10000000)),
  },
  assetCondition: { required: helpers.withMessage('Please select an asset condition.', required) },
  vendorType: { required: helpers.withMessage('Please select a vendor type.', required) },
  loanTerm: { required: helpers.withMessage('Please select a loan term.', required) },
  assetYear: {
    required: helpers.withMessage('Please enter an asset year.', required),
    between: helpers.withMessage(
      `Please enter an asset year between 1900 and ${new Date().getFullYear() + 1}.`,
      between(1900, new Date().getFullYear() + 1)
    ),
  },
};

const v = useVuelidate(
  rules,
  {
    loanAmount,
    assetType,
    assetSubType,
    assetCondition,
    vendorType,
    loanTerm,
    assetYear,
  },
  { $registerAs: StepNames.loanPurpose }
);

function onSelectAssetType() {
  assetSubType.value = undefined;

  if (assetType.value?.label === AssetType.Bike) {
    assetSubTypeOptions.value = [
      {
        label: AssetType.Registered,
        icon: IconList.bike,
      },
      {
        label: AssetType.Unregistered,
        icon: IconList.bike_unregistered,
      },
    ];
  } else if (assetType.value?.label === AssetType.Boat) {
    assetSubTypeOptions.value = [
      {
        label: AssetType.Trailered,
        icon: IconList.boat_trailered,
      },
      {
        label: AssetType.Moored,
        icon: IconList.boat_moored,
      },
      {
        label: AssetType.Jetski,
        icon: IconList.jetski,
      },
    ];
  } else if (assetType.value?.label === AssetType.Caravan) {
    assetSubTypeOptions.value = [
      {
        label: AssetType.Caravan,
        icon: IconList.caravan,
      },
      {
        label: AssetType['Camper Trailer'],
        icon: IconList.camper_trailer,
      },
      {
        label: AssetType['Motor Home'],
        icon: IconList.motorhome,
      },
    ];
  }
}

const loanTermYears = computed(() => (loanTerm.value === 1 ? `${loanTerm.value} year` : `${loanTerm.value} years`));
</script>

<template>
  <div>
    <div class="nd-flex nd-flex-col nd-items-center">
      <h1 class="nd-mb-5 nd-text-3xl nd-font-bold nd-leading-10 nd-text-primary-500">
        {{ title }}
      </h1>
      <span class="nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">What are you looking to purchase?</span>
      <RadioGroup
        v-model="assetType"
        @update:model-value="onSelectAssetType"
        class="nd-grid nd-grid-cols-1 @2xl:nd-grid-cols-2 @4xl:nd-grid-cols-4 nd-justify-center nd-gap-x-3 nd-gap-y-3 nd-py-6"
      >
        <RadioGroupOption v-for="(type, idx) in assetTypes" :key="idx" v-slot="{ checked }" :value="type">
          <div
            class="nd-grid nd-h-30 nd-w-40 nd-cursor-pointer nd-place-content-center nd-drop-shadow-md nd-rounded-md nd-bg-white nd-px-3 nd-py-4 nd-transition-all nd-duration-100"
            :class="[
              checked && '!nd-outline !nd-outline-4 !nd-outline-primary-200 nd-shadow-md',
              v.assetType.$errors.length && 'nd-border nd-border-red-400',
            ]"
          >
            <div class="nd-grid nd-place-content-center">
              <Icon class="nd-text-primary-500" :icon="type.icon" :size="40" />
            </div>
            <div class="nd-text-center nd-font-semibold">{{ type.label }}</div>
          </div>
        </RadioGroupOption>
      </RadioGroup>
      <div class="nd-flex nd-justify-center nd--mt-3">
        <small class="p-error" id="input-error">{{ v.assetType.$errors[0]?.$message || '&nbsp;' }}</small>
      </div>
      <div v-if="assetSubTypeRequired">
        <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">
          What is the specific type of asset?
        </div>
        <RadioGroup v-model="assetSubType" class="nd-flex nd-flex-wrap nd-justify-center nd-gap-x-3 nd-gap-y-3 nd-py-6">
          <RadioGroupOption v-for="(type, idx) in assetSubTypeOptions" :key="idx" v-slot="{ checked }" :value="type">
            <div
              class="nd-grid nd-h-30 nd-w-40 nd-cursor-pointer nd-place-content-center nd-rounded-md nd-bg-white nd-px-3 nd-py-4 nd-shadow nd-transition-all nd-duration-100"
              :class="[
                checked && '!nd-outline !nd-outline-4 !nd-outline-primary-200 nd-shadow-md',
                v.assetSubType.$errors.length && 'nd-border nd-border-red-400',
              ]"
            >
              <div class="nd-grid nd-place-content-center">
                <Icon class="nd-text-primary-500" :icon="type.icon" :size="40" />
              </div>
              <div class="nd-mt-2 nd-text-center nd-font-semibold">{{ type.label }}</div>
            </div>
          </RadioGroupOption>
        </RadioGroup>
        <div class="nd-flex nd-justify-center nd--mt-3">
          <small class="p-error" id="input-error">{{ v.assetSubType.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
      </div>
      <div class="nd-w-full nd-flex nd-flex-col nd-leading-6 nd-mt-4">
        <div class="nd-flex nd-flex-col nd-items-center">
          <div class="nd-text-center nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600 nd-mb-2">
            What is the loan amount required?
          </div>
          <div class="nd-w-full @3xl:nd-w-80 nd-text-center">
            <InputNumber
              v-model="loanAmount"
              class="nd-w-full"
              :class="{
                'p-invalid': v.loanAmount.$errors?.length,
              }"
              placeholder="$"
              input-id="currency-aud"
              mode="currency"
              currency="AUD"
              locale="en-AU"
              :max="10000000"
              :min="5000"
              :max-fraction-digits="0"
              @blur="v.loanAmount.$touch"
            />
          </div>
          <small class="p-error" id="loan-amount-error">{{ v.loanAmount.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
        <div class="nd-flex nd-flex-col nd-items-center">
          <div class="nd-text-lg nd-font-semibold nd-text-gray-600 nd-mb-2">What is the asset condition?</div>
          <div class="nd-w-full @3xl:nd-w-80">
            <Dropdown
              v-model="assetCondition"
              :options="conditionOptions"
              class="nd-w-full"
              :class="{
                'p-invalid': v.assetCondition.$errors.length,
              }"
              @blur="v.assetCondition.$touch"
            />
          </div>
          <small class="p-error" id="asset-condition-error">{{
            v.assetCondition.$errors[0]?.$message || '&nbsp;'
          }}</small>
        </div>
        <div class="nd-flex nd-flex-col nd-items-center">
          <div class="nd-text-lg nd-font-semibold nd-text-gray-600 nd-mb-2">Who are you buying the asset from?</div>
          <div class="nd-w-full @3xl:nd-w-80">
            <Dropdown
              v-model="vendorType"
              :options="vendorTypeOptions"
              class="nd-w-full"
              :class="{
                'p-invalid': v.vendorType.$errors.length,
              }"
              @blur="v.vendorType.$touch"
            />
          </div>
          <small class="p-error" id="vendor-type-error">{{ v.vendorType.$errors[0]?.$message || '&nbsp;' }}</small>
        </div>
        <div class="nd-flex nd-flex-col nd-gap-y-3 nd-items-center">
          <div class="nd-text-lg nd-font-semibold nd-leading-5 nd-text-gray-600">
            What year was the asset manufactured?
          </div>
          <div class="nd-w-full @3xl:nd-w-80">
            <InputMask
              v-model="assetYear"
              class="nd-w-full"
              :class="{
                'p-invalid': v.assetYear.$errors?.length,
              }"
              mask="9999"
              slot-char=""
              placeholder="yyyy"
              @blur="v.assetYear.$touch"
            >
            </InputMask>
            <div class="nd-flex nd-justify-center">
              <small class="p-error" id="input-error">{{ v.assetYear.$errors[0]?.$message || '&nbsp;' }}</small>
            </div>
          </div>
        </div>
      </div>
      <div class="nd-mt-3 nd-w-full">
        <div class="nd-text-lg nd-font-semibold">How many years would you like to pay the loan over?</div>
        <div class="nd-my-4 nd-w-full">
          <Slider v-model="loanTerm" class="" :min="1" :max="7" :step="1" />
          <div class="nd-mt-2 nd-text-center nd-text-lg">{{ loanTermYears }}</div>
        </div>
      </div>
    </div>
  </div>
</template>
