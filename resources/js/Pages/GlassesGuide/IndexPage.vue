<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodText } from '@positivegroup/nodifi-component-library';
import { computed, ref, watch } from 'vue';

type Manufacturer = { id: string; name: string };
type Model = { id: string; name: string };
type Variant = { id: string; name: string };
type KmAdjustment = { ['adjusted-actual-km']: string; ['adjustment-amount']: string };
type Option = { id: string; value: string };
type VehicleDetails = {
  imageUrl: string;
  model: string;
  nvic: string;
  newPrice: string;
};
type TableData = {
  headers: string[];
  rows: string[][];
};
type AutoDetail = {
  averagekm: string;
  averagekmfor: string;
  averagekmthen: string;
  ['class-code']: string;
  ['class-name']: string;
  ['model-name']: string;
  ['nvic-cur']: string;
  ['nvic-model']: string;
  ['release-date']: string;
  retail: string;
  rrp: string;
  trade: string;
  ['trade-low']: string;
  ['year-create']: string;
};

const props = defineProps<{
  years: string[];
  manufacturers?: Manufacturer[];
  models?: Model[];
  variants?: Variant[];
  autoDetails?: AutoDetail[];
  kmAdjustment?: KmAdjustment;
}>();

const selectedVehicle = ref<AutoDetail | undefined>();
const vehicleDetails = ref<VehicleDetails | undefined>();
const tradeValues = ref<TableData>({
  headers: ['TRADE LOW', 'TRADE', 'RETAIL VALUE'],
  rows: [],
});
const selectedYear = ref<Option | undefined>();
const selectedManufacturer = ref<Option | undefined>();
const selectedModel = ref<Option | undefined>();
const selectedVariant = ref<Option | undefined>();
const kilometers = ref('');
const manufacturerOptions = ref<Option[] | undefined>(undefined);
const modelOptions = ref<Option[] | undefined>(undefined);
const variantOptions = ref<Option[] | undefined>(undefined);
const autoDetailOptions = ref<Option[] | undefined>(undefined);

function onChangeYear() {
  selectedManufacturer.value =
    selectedModel.value =
    selectedVariant.value =
    selectedVehicle.value =
    manufacturerOptions.value =
    modelOptions.value =
    variantOptions.value =
    autoDetailOptions.value =
    vehicleDetails.value =
      undefined;
  router.visit(window.location.origin + window.location.pathname, {
    only: ['manufacturers'],
    data: {
      year: selectedYear.value?.value,
    },
    preserveState: true,
  });
}

function onChangeManufacturer() {
  selectedModel.value =
    selectedVariant.value =
    selectedVehicle.value =
    modelOptions.value =
    variantOptions.value =
    autoDetailOptions.value =
    vehicleDetails.value =
      undefined;
  router.visit(window.location.origin + window.location.pathname, {
    only: ['models'],
    data: {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id,
    },
    preserveState: true,
  });
}

function onChangeModel() {
  selectedVariant.value =
    selectedVehicle.value =
    variantOptions.value =
    autoDetailOptions.value =
    vehicleDetails.value =
      undefined;
  router.visit(window.location.origin + window.location.pathname, {
    only: ['variants', 'autoDetails'],
    data: {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id,
      model: selectedModel.value?.id,
    },
    preserveState: true,
  });
}

function onChangeVariant() {
  router.visit(window.location.origin + window.location.pathname, {
    only: ['variants', 'autoDetails'],
    data: {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id,
      model: selectedModel.value?.id,
      variantName: selectedVariant.value?.value,
    },
    preserveState: true,
  });
}

function onChangeVariantSelection(event) {
  const vehicle = props?.autoDetails?.find((vehicle) => vehicle['nvic-cur'] === event.id);
  if (vehicle) {
    selectedVehicle.value = vehicle;
    vehicleDetails.value = {
      imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${vehicle['nvic-cur']}.jpg`,
      model: selectedManufacturer.value?.value ?? '',
      nvic: vehicle['nvic-cur'],
      newPrice: vehicle['rrp'].slice(0, -2),
    };
    tradeValues.value.rows = [
      [`$ ${vehicle['trade-low'].slice(0, -2)}`, `$ ${vehicle.trade.slice(0, -2)}`, `$ ${vehicle.retail.slice(0, -2)}`],
      ['$ 0', '$ 0', '$ 0'],
      [`$ ${vehicle['trade-low'].slice(0, -2)}`, `$ ${vehicle.trade.slice(0, -2)}`, `$ ${vehicle.retail.slice(0, -2)}`],
    ];
    kilometers.value = vehicle.averagekm;
  }
}

function onUpdateKilometers() {
  router.visit(window.location.origin + window.location.pathname, {
    only: ['kmAdjustment'],
    data: {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id,
      model: selectedModel.value?.id,
      variantName: selectedVariant.value?.value,
      ['average-km']: selectedVehicle.value?.averagekm ?? 0,
      ['actual-km']: kilometers.value ?? 0,
      nvic: selectedVehicle.value?.['nvic-cur'] ?? '',
    },
    preserveState: true,
  });
}

const yearOptions = computed(() => {
  return props.years.map((value, idx) => ({ id: idx, value: value }));
});

watch(
  () => props.manufacturers,
  () => (manufacturerOptions.value = props?.manufacturers?.map((value) => ({ id: value.id, value: value.name })))
);

watch(
  () => props.models,
  () => (modelOptions.value = props?.models?.map((value) => ({ id: value.id, value: value.name })))
);

watch(
  () => props.variants,
  () => (variantOptions.value = props?.variants?.map((value) => ({ id: value.id, value: value.name })))
);

watch(
  () => props.autoDetails,
  () =>
    (autoDetailOptions.value = props?.autoDetails?.map((value) => ({
      id: value['nvic-cur'],
      value: value['model-name'],
    })))
);

watch(
  () => props.kmAdjustment,
  () => {
    const vehicle = props?.autoDetails?.find((vehicle) => vehicle['nvic-cur'] === selectedVehicle.value?.['nvic-cur']);
    if (vehicle) {
      tradeValues.value.rows = [
        [
          `$ ${parseInt(vehicle['trade-low'].slice(0, -2))}`,
          `$ ${parseInt(vehicle.trade.slice(0, -2))}`,
          `$ ${parseInt(vehicle.retail.slice(0, -2))}`,
        ],
        [
          `$ ${parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0') / 3}`,
          `$ ${parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0') / 2}`,
          `$ ${parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0')}`,
        ],
        [
          `$ ${
            parseInt(vehicle['trade-low'].slice(0, -2)) + parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0') / 3
          }`,
          `$ ${parseInt(vehicle.trade.slice(0, -2)) + parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0') / 2}`,
          `$ ${parseInt(vehicle.retail.slice(0, -2)) + parseInt(props.kmAdjustment?.['adjustment-amount'] ?? '0')}`,
        ],
      ];
    }
  }
);
</script>

<template>
  <div class="bg-neutral-light-6 rounded-xl drop-shadow-2 h-full nod-p-6">
    <Head title="Glasses Guide" />
    <div>
      <NodText type="display2 text-center mb-6">Glasses Guide</NodText>
      <div class="bg-primary-6 p-6 rounded-xl">
        <GlassesGuide
          v-model:year="selectedYear"
          v-model:manufacturer="selectedManufacturer"
          v-model:model="selectedModel"
          v-model:variant="selectedVariant"
          v-model:kilometers="kilometers"
          :year-options="yearOptions"
          :manufacturer-options="manufacturerOptions"
          :model-options="modelOptions"
          :variant-options="variantOptions"
          :auto-detail-options="autoDetailOptions"
          :vehicle-details="vehicleDetails"
          :trade-values="tradeValues"
          @update:year="onChangeYear()"
          @update:manufacturer="onChangeManufacturer()"
          @update:model="onChangeModel()"
          @update:variant="onChangeVariant()"
          @changed-variant-selection="onChangeVariantSelection($event)"
          @clicked-update-kilometers="onUpdateKilometers()"
        />
      </div>
    </div>
  </div>
</template>
