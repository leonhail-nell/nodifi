<script setup lang="ts">
import useInertiaReloads from '@/Composables/useInertiaReloads';
import {
  AutoDetail,
  KmAdjustment,
  Option,
  autoDetailToTradeValues,
  autoDetailToVehicleDetails,
  autoDetailsToOptions,
  getAutoDetail,
} from '@/Services/glassGuide';
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodKeyValueTable, NodModalCard, NodText } from '@positivegroup/nodifi-component-library';
import { toPairs } from 'lodash';
import { computed, ref } from 'vue';

const props = withDefaults(
  defineProps<{
    years: string[];
    manufacturers?: App.Data.GlassGuide.Client.ManufacturerData[];
    models?: Option[];
    variants?: Option[];
    autoDetails?: AutoDetail[];
    kmAdjustment?: KmAdjustment;
    vehicleSpecification?: Record<string | number, string>;
  }>(),
  {
    manufacturers: () => [],
    models: () => [],
    variants: () => [],
    autoDetails: () => [],
  }
);

const reload = useInertiaReloads<App.Data.GlassGuide.GlassGuidePageRequestData>({
  year: undefined,
  manufacturer: undefined,
  model: undefined,
  variant: undefined,
  nvic: undefined,
});

const selectedYear = ref<Option | undefined>();
const selectedManufacturer = ref<Option | undefined>();
const selectedModel = ref<Option | undefined>();
const selectedVariant = ref<Option | undefined>();
const selectedVehicle = ref<Option | undefined>();

const kilometers = ref('');
const formattedVehicleSpecification = computed(() =>
  toPairs(props.vehicleSpecification).map(([key, value]) => [key, value])
);
const vehicleInfoModalOpen = ref(false);

function onChangeYear(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedYear.value = event;

  reload(['manufacturers', 'models', 'variants', 'autoDetails'], {
    year: event.value,
  });
}

function onChangeManufacturer(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedManufacturer.value = event;

  reload(['models', 'variants', 'autoDetails'], {
    year: selectedYear?.value?.value,
    manufacturer: event.id.toString(),
  });
}

function onChangeModel(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedModel.value = event;

  reload(['variants', 'autoDetails'], {
    year: selectedYear?.value?.value,
    manufacturer: selectedManufacturer?.value?.id.toString(),
    model: event.id.toString(),
  });
}

function onChangeVariant(event: Option | Option[]) {
  event = Array.isArray(event) ? event[0] ?? { id: '', value: '' } : event;
  selectedVariant.value = event;

  reload(['autoDetails'], {
    year: selectedYear?.value?.value,
    manufacturer: selectedManufacturer?.value?.id.toString(),
    model: selectedModel?.value?.id.toString(),
    variant: event.value,
  });
}

function onChangeVariantSelection(event: Option) {
  selectedVehicle.value = event;
  kilometers.value = getAutoDetail(props.autoDetails, event.id.toString())?.['averagekm'];

  if (selectedVehicle.value) {
    reload(['vehicleSpecification'], {
      year: selectedYear?.value?.value,
      manufacturer: selectedManufacturer?.value?.id.toString(),
      model: selectedModel?.value?.id.toString(),
      variant: selectedVariant?.value?.value,
      nvic: event.id.toString(),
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
      averagekm: getAutoDetail(props.autoDetails, selectedVehicle.value?.id.toString() || '')?.averagekm || 0,
      actualkm: kilometers.value || 0,
      nvic: selectedVehicle.value?.id,
    },
  });
}
</script>

<template>
  <div class="bg-white rounded-xl drop-shadow-2 h-full nod-p-6">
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
          :year-options="props.years.map((value, key) => ({ id: key, value }))"
          :manufacturer-options="props.manufacturers.map((value) => ({ id: value.code, value: value.name }))"
          :model-options="props.models"
          :variant-options="props.variants"
          :auto-detail-options="autoDetailsToOptions(props.autoDetails)"
          :vehicle-details="
            selectedVehicle
              ? autoDetailToVehicleDetails(getAutoDetail(props.autoDetails, selectedVehicle.id))
              : undefined
          "
          :trade-values="
            selectedVehicle
              ? autoDetailToTradeValues(
                  getAutoDetail(props.autoDetails, selectedVehicle?.id),
                  kmAdjustment?.['adjustment-amount']
                )
              : undefined
          "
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
