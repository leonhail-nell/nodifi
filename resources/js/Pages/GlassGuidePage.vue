<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodKeyValueTable, NodModalCard, NodText } from '@positivegroup/nodifi-component-library';
import { ref } from 'vue';

type KmAdjustment = { ['adjusted-actual-km']: string; ['adjustment-amount']: string };
type Option = { id: string | number; value: string };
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
type AutoDetail = Option & {
  averagekm: string;
  averagekmfor: string;
  averagekmthen: string;
  'class-code': string;
  'class-name': string;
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

const props = withDefaults(
  defineProps<{
    years: Option[];
    manufacturers?: Option[];
    models?: Option[];
    variants?: Option[];
    autoDetails?: AutoDetail[];
    kmAdjustment?: KmAdjustment;
    vehicleSpecification?: Record<string | number, string>;
  }>(),
  {
    manufacturers: [],
    models: [],
    variants: [],
    autoDetails: [],
  }
);

const selectedYear = ref<Option | undefined>();
const selectedManufacturer = ref<Option | undefined>();
const selectedModel = ref<Option | undefined>();
const selectedVariant = ref<Option | undefined>();

const selectedVehicle = ref<AutoDetail | undefined>();
const vehicleDetails = ref<VehicleDetails | undefined>();
const tradeValues = ref<TableData>({
  headers: ['TRADE LOW', 'TRADE', 'RETAIL VALUE'],
  rows: [],
});
const autoDetailOptions = ref<Option[] | undefined>(undefined);
const kilometers = ref('');
const formattedVehicleSpecification = ref();
const vehicleInfoModalOpen = ref(false);

const i18 = new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' });

function reload(only: string[], year?: string, manufacturer?: string, model?: string, variant?: string, nvic?: string) {
  router.reload({
    only,
    data: {
      year,
      manufacturer,
      model,
      variant,
      nvic,
    },
  });
}

function onChangeYear(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedYear.value = event;

  reload(['manufacturers', 'models', 'variants', 'autoDetails'], event.value);
}

function onChangeManufacturer(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedManufacturer.value = event;

  reload(['models', 'variants', 'autoDetails'], selectedYear?.value?.value, event.id.toString());
}

function onChangeModel(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedModel.value = event;

  reload(
    ['variants', 'autoDetails'],
    selectedYear?.value?.value,
    selectedManufacturer?.value?.id.toString(),
    event.id.toString()
  );
}

function onChangeVariant(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedVariant.value = event;

  reload(
    ['autoDetails'],
    selectedYear?.value?.value,
    selectedManufacturer?.value?.id.toString(),
    selectedModel?.value?.id.toString(),
    event.value
  );
}

function onChangeVariantSelection(event: Option) {
  const vehicle = props?.autoDetails?.find((vehicle) => vehicle['nvic-cur'] === event.id);

  if (vehicle) {
    router.reload({
      only: ['vehicleSpecification', 'selectedVehicle'],
      data: {
        year: selectedYear?.value?.value,
        manufacturer: selectedManufacturer?.value?.id,
        model: selectedModel?.value?.id,
        variant: selectedVariant?.value?.value,
        nvic: vehicle['nvic-cur'],
      },
    });
  }
}

function onUpdateKilometers() {
  router.reload({
    only: ['kmAdjustment'],
    data: {
      year: selectedYear?.value?.value,
      manufacturer: selectedManufacturer?.value?.id,
      model: selectedModel?.value?.id,
      variant: selectedVariant?.value?.value,
      averagekm: selectedVehicle.value?.averagekm || 0,
      actualkm: kilometers.value || 0,
      nvic: selectedVehicle.value?.['nvic-cur'],
    },
  });
}

// watch(
//   () => props.autoDetails,
//   () => {
//     // TODO: glasses guide should check for length as empty error is truthy
//     if (props.autoDetails.length < 1) {
//       autoDetailOptions.value = undefined;
//       return;
//     }
//     return (autoDetailOptions.value = props?.autoDetails?.map((value) => ({
//       id: value['nvic-cur'],
//       value: value['model-name'],
//     })));
//   },
//   {
//     immediate: true,
//   }
// );

// watch(
//   () => props.vehicleSpecification,
//   () => {
//     if (!props.vehicleSpecification) {
//       return;
//     }
//     formattedVehicleSpecification.value = toPairs(props.vehicleSpecification).map(([key, value]) => [key, value]);
//   }
// );

// watch(
//   () => props.selectedVehicle,
//   () => {
//     if (!props.selectedVehicle) {
//       vehicleDetails.value = undefined;
//       return;
//     }
//     vehicleDetails.value = {
//       imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${props.selectedVehicle['nvic-cur']}.jpg`,
//       model: props.selectedModel?.value ?? '',
//       nvic: props.selectedVehicle['nvic-cur'],
//       newPrice: props.selectedVehicle['rrp'].slice(0, -2),
//     };
//     tradeValues.value.rows = [
//       [
//         `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
//         `${i18.format(Number(props.selectedVehicle.trade))}`,
//         `${i18.format(Number(props.selectedVehicle.retail))}`,
//       ],
//       [`${i18.format(0)}`, `${i18.format(0)}`, `${i18.format(0)}`],
//       [
//         `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
//         `${i18.format(Number(props.selectedVehicle.trade))}`,
//         `${i18.format(Number(props.selectedVehicle.retail))}`,
//       ],
//     ];
//     kilometers.value = props.selectedVehicle.averagekm;
//   },
//   {
//     immediate: true,
//   }
// );

// watch(
//   () => props.kmAdjustment,
//   () => {
//     if (!props.kmAdjustment || !props.selectedVehicle) {
//       return;
//     }
//     tradeValues.value.rows = [
//       [
//         `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
//         `${i18.format(Number(props.selectedVehicle.trade))}`,
//         `${i18.format(Number(props.selectedVehicle.retail))}`,
//       ],
//       [
//         `${i18.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3)}`,
//         `${i18.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2)}`,
//         `${i18.format(Number(props.kmAdjustment?.['adjustment-amount']) ?? 0)}`,
//       ],
//       [
//         `${i18.format(
//           Number(props.selectedVehicle['trade-low']) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3
//         )}`,
//         `${i18.format(
//           Number(props.selectedVehicle.trade) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2
//         )}`,
//         `${i18.format(Number(props.selectedVehicle.retail) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0))}`,
//       ],
//     ];
//   }
// );
</script>

<template>
  <div class="bg-neutral-light-6 rounded-xl drop-shadow-2 h-full nod-p-6">
    <Head title="Glass's Guide" />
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
      <NodText type="display2" class="text-center mb-6">Glass's Guide</NodText>
      <div class="bg-primary-6 p-6 rounded-xl nod-flex-1">
        <GlassesGuide
          :year="selectedYear"
          :manufacturer="selectedManufacturer"
          :model="selectedModel"
          :variant="selectedVariant"
          v-model:kilometers="kilometers"
          :year-options="props.years"
          :manufacturer-options="props.manufacturers"
          :model-options="props.models"
          :variant-options="props.variants"
          :auto-detail-options="autoDetailOptions"
          :auto-detail-selection="selectedVehicle"
          :vehicle-details="vehicleDetails"
          :trade-values="tradeValues"
          @update:year="onChangeYear"
          @update:manufacturer="onChangeManufacturer"
          @update:model="onChangeModel"
          @update:variant="onChangeVariant"
          @changed-variant-selection="onChangeVariantSelection($event)"
          @clicked-update-kilometers="onUpdateKilometers()"
          @clicked-info-icon="vehicleInfoModalOpen = !vehicleInfoModalOpen"
        />
      </div>
    </div>
  </div>
</template>
