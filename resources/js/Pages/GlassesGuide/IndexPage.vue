<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodKeyValueTable, NodModalCard, NodText } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';
import { toPairs } from 'rambda';
import { ref, watch } from 'vue';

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
  selectedYear?: Option;
  selectedManufacturer?: Option;
  selectedModel?: Option;
  selectedVariant?: Option;
  selectedVehicle?: AutoDetail;
  years: Option[];
  manufacturers: Option[];
  models: Option[];
  variants: Option[];
  autoDetails: AutoDetail[];
  kmAdjustment?: KmAdjustment;
  vehicleSpecification?: Record<string | number, string>;
}>();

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

function onChangeYear(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;

  router.visit(route('inertia.glasses-guide'), {
    data: {
      year: event.value,
    },
    preserveState: true,
  });
}

function onChangeManufacturer(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;

  router.visit(route('inertia.glasses-guide'), {
    data: {
      year: props.selectedYear?.value,
      manufacturer: event.id,
    },
    preserveState: true,
  });
}

function onChangeModel(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;

  router.visit(route('inertia.glasses-guide'), {
    data: {
      year: props.selectedYear?.value,
      manufacturer: props.selectedManufacturer?.id,
      model: event.id,
    },
    preserveState: true,
  });
}

function onChangeVariant(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;

  router.visit(route('inertia.glasses-guide'), {
    data: {
      year: props.selectedYear?.value,
      manufacturer: props.selectedManufacturer?.id,
      model: props.selectedModel?.id,
      variant: event.value,
    },
    preserveState: true,
  });
}

function onChangeVariantSelection(event: Option) {
  const vehicle = props?.autoDetails?.find((vehicle) => vehicle['nvic-cur'] === event.id);
  if (vehicle) {
    router.visit(route('inertia.glasses-guide'), {
      only: ['vehicleSpecification', 'selectedVehicle'],
      data: {
        year: props.selectedYear?.value,
        manufacturer: props.selectedManufacturer?.id,
        model: props.selectedModel?.id,
        variant: props.selectedVariant?.value,
        nvic: vehicle['nvic-cur'],
      },
      preserveState: true,
    });
  }
}

function onUpdateKilometers() {
  if (!kilometers.value) {
    return;
  }
  router.visit(route('inertia.glasses-guide'), {
    only: ['kmAdjustment'],
    data: {
      year: props.selectedYear?.value,
      manufacturer: props.selectedManufacturer?.id,
      model: props.selectedModel?.id,
      variant: props.selectedVariant?.value,
      ['average-km']: selectedVehicle.value?.averagekm || 0,
      ['actual-km']: kilometers.value,
      nvic: props.selectedVehicle?.['nvic-cur'],
    },
    preserveState: true,
  });
}

watch(
  () => props.autoDetails,
  () => {
    // TODO: glasses guide should check for length as empty error is truthy
    if (props.autoDetails.length < 1) {
      autoDetailOptions.value = undefined;
      return;
    }
    return (autoDetailOptions.value = props?.autoDetails?.map((value) => ({
      id: value['nvic-cur'],
      value: value['model-name'],
    })));
  },
  {
    immediate: true,
  }
);

watch(
  () => props.vehicleSpecification,
  () => {
    if (!props.vehicleSpecification) {
      return;
    }
    formattedVehicleSpecification.value = toPairs(props.vehicleSpecification).map(([key, value]) => [key, value]);
  }
);

watch(
  () => props.selectedVehicle,
  () => {
    if (!props.selectedVehicle) {
      vehicleDetails.value = undefined;
      return;
    }
    vehicleDetails.value = {
      imageUrl: `https://autoedgenet.com.au/Pictures/Auto/${props.selectedVehicle['nvic-cur']}.jpg`,
      model: props.selectedModel?.value ?? '',
      nvic: props.selectedVehicle['nvic-cur'],
      newPrice: props.selectedVehicle['rrp'].slice(0, -2),
    };
    tradeValues.value.rows = [
      [
        `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
        `${i18.format(Number(props.selectedVehicle.trade))}`,
        `${i18.format(Number(props.selectedVehicle.retail))}`,
      ],
      [`${i18.format(0)}`, `${i18.format(0)}`, `${i18.format(0)}`],
      [
        `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
        `${i18.format(Number(props.selectedVehicle.trade))}`,
        `${i18.format(Number(props.selectedVehicle.retail))}`,
      ],
    ];
    kilometers.value = props.selectedVehicle.averagekm;
  },
  {
    immediate: true,
  }
);

watch(
  () => props.kmAdjustment,
  () => {
    if (!props.kmAdjustment || !props.selectedVehicle) {
      return;
    }
    tradeValues.value.rows = [
      [
        `${i18.format(Number(props.selectedVehicle['trade-low']))}`,
        `${i18.format(Number(props.selectedVehicle.trade))}`,
        `${i18.format(Number(props.selectedVehicle.retail))}`,
      ],
      [
        `${i18.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3)}`,
        `${i18.format(Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2)}`,
        `${i18.format(Number(props.kmAdjustment?.['adjustment-amount']) ?? 0)}`,
      ],
      [
        `${i18.format(
          Number(props.selectedVehicle['trade-low']) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 3
        )}`,
        `${i18.format(
          Number(props.selectedVehicle.trade) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0) / 2
        )}`,
        `${i18.format(Number(props.selectedVehicle.retail) + Number(props.kmAdjustment?.['adjustment-amount'] ?? 0))}`,
      ],
    ];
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
      <NodText type="display2" class="text-center mb-6">Glasses Guide</NodText>
      <div class="bg-primary-6 p-6 rounded-xl nod-flex-1">
        <GlassesGuide
          :year="props.selectedYear"
          :manufacturer="props.selectedManufacturer"
          :model="props.selectedModel"
          :variant="props.selectedVariant"
          v-model:kilometers="kilometers"
          :year-options="props.years"
          :manufacturer-options="props.manufacturers"
          :model-options="props.models"
          :variant-options="props.variants"
          :auto-detail-options="autoDetailOptions"
          :auto-detail-selection="props.selectedVehicle"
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
