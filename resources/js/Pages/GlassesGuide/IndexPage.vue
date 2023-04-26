<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodKeyValueTable, NodModalCard, NodText } from '@positivegroup/nodifi-component-library';
import { toPairs } from 'rambda';
import { ref, watch } from 'vue';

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
  years: Option[];
  manufacturers?: Option[];
  models?: Option[];
  variants?: Option[];
  autoDetails?: AutoDetail[];
  kmAdjustment?: KmAdjustment;
  vehicleSpecification?: any;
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
const manufacturerOptions = ref<Option[] | undefined>(undefined);
const modelOptions = ref<Option[] | undefined>(undefined);
const variantOptions = ref<Option[] | undefined>(undefined);
const autoDetailOptions = ref<Option[] | undefined>(undefined);
const kilometers = ref('');
const formattedVehicleSpecification = ref();
const vehicleInfoModalOpen = ref(false);

// use i18n? https://vue-i18n.intlify.dev/
// use toastification? https://github.com/Maronato/vue-toastification
const _ = new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' });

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
  router.visit('/glasses-guide', {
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
  router.visit('/glasses-guide', {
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
  router.visit('/glasses-guide', {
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
  router.visit('/glasses-guide', {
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
      [
        `${_.format(Number(vehicle['trade-low']))}`,
        `${_.format(Number(vehicle.trade))}`,
        `${_.format(Number(vehicle.retail))}`,
      ],
      [`${_.format(0)}`, `${_.format(0)}`, `${_.format(0)}`],
      [
        `${_.format(Number(vehicle['trade-low']))}`,
        `${_.format(Number(vehicle.trade))}`,
        `${_.format(Number(vehicle.retail))}`,
      ],
    ];
    kilometers.value = vehicle.averagekm;
    router.visit('/glasses-guide', {
      only: ['vehicleSpecification'],
      data: {
        year: selectedYear.value?.value,
        manufacturer: selectedManufacturer.value?.id,
        model: selectedModel.value?.id,
        variantName: selectedVariant.value?.value,
        nvic: selectedVehicle.value?.['nvic-cur'] ?? '',
      },
      preserveState: true,
    });
  }
}

function onUpdateKilometers() {
  if (!kilometers.value) {
    return;
  }
  router.visit('/glasses-guide', {
    only: ['kmAdjustment'],
    data: {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id,
      model: selectedModel.value?.id,
      variantName: selectedVariant.value?.value,
      ['average-km']: selectedVehicle.value?.averagekm || 0,
      ['actual-km']: kilometers.value,
      nvic: selectedVehicle.value?.['nvic-cur'] ?? '',
    },
    preserveState: true,
  });
}

watch(
  () => props.manufacturers,
  () => (manufacturerOptions.value = props.manufacturers)
);

watch(
  () => props.models,
  () => (modelOptions.value = props.models)
);

watch(
  () => props.variants,
  () => (variantOptions.value = props.variants)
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
  () => props.vehicleSpecification,
  () => (formattedVehicleSpecification.value = toPairs(props.vehicleSpecification).map(([key, value]) => [key, value]))
);

watch(
  () => props.kmAdjustment,
  () => {
    const vehicle = props?.autoDetails?.find((vehicle) => vehicle['nvic-cur'] === selectedVehicle.value?.['nvic-cur']);
    if (vehicle) {
      tradeValues.value.rows = [
        [
          `${_.format(Number(vehicle['trade-low']))}`,
          `${_.format(Number(vehicle.trade))}`,
          `${_.format(Number(vehicle.retail))}`,
        ],
        [
          `${_.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3)}`,
          `${_.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2)}`,
          `${_.format(Number(props.kmAdjustment?.['adjustment-amount']) ?? 0)}`,
        ],
        [
          `${_.format(Number(vehicle['trade-low']) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3)}`,
          `${_.format(Number(vehicle.trade) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2)}`,
          `${_.format(Number(vehicle.retail) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0))}`,
        ],
      ];
    }
  }
);
</script>

<template>
  <div class="bg-neutral-light-6 rounded-xl drop-shadow-2 h-full nod-p-6">
    <Head title="Glasses Guide" />
    <NodModalCard v-if="vehicleInfoModalOpen" @closed="vehicleInfoModalOpen = false">
      <template #header>
        <div class="text-center">
          <NodText type="display3">Vehicle Specifications</NodText>
        </div>
      </template>
      <template #body>
        <NodKeyValueTable class="mb-8" :data="formattedVehicleSpecification" />
      </template>
    </NodModalCard>
    <div class="nod-flex nod-h-full nod-flex-col">
      <NodText type="display2 text-center mb-6">Glasses Guide</NodText>
      <div class="bg-primary-6 p-6 rounded-xl nod-flex-1">
        <GlassesGuide
          v-model:year="selectedYear"
          v-model:manufacturer="selectedManufacturer"
          v-model:model="selectedModel"
          v-model:variant="selectedVariant"
          v-model:kilometers="kilometers"
          :year-options="props.years"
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
          @clicked-info-icon="vehicleInfoModalOpen = !vehicleInfoModalOpen"
        />
      </div>
    </div>
  </div>
</template>
