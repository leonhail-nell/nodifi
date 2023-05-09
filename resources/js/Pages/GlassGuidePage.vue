<script setup lang="ts">
import useInertiaReloads from '@/Composables/useInertiaReloads';
import { getTradeValues, getVehicleDetails } from '@/Services/glassGuide';
import { unwrap } from '@/Services/util';
import { Option } from '@/Types/types';
import { Head, router } from '@inertiajs/vue3';
import { GlassesGuide, NodModalCard, NodText } from '@positivegroup/nodifi-component-library';
import { computed, ref } from 'vue';

const props = withDefaults(
  defineProps<{
    years: string[];
    manufacturers?: App.Data.GlassGuide.ManufacturerData[];
    models?: App.Data.GlassGuide.ModelData[];
    variants?: App.Data.GlassGuide.VariantData[];
    autoDetails?: App.Data.GlassGuide.AutoDetailsData[];
    kilometersAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData;
    autoDetailsSpecification?: App.Data.GlassGuide.AutoDetailsSpecificationData;
  }>(),
  {
    manufacturers: () => [],
    models: () => [],
    variants: () => [],
    autoDetails: () => [],
    kilometersAdjustment: undefined,
    autoDetailsSpecification: undefined,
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

const yearOptions = computed(() => props.years.map((value, id) => ({ id, value })));
const manufacturerOptions = computed(() => props.manufacturers.map((value) => ({ id: value.code, value: value.name })));
const modelOptions = computed(() => props.models.map((value) => ({ id: value.code, value: value.name })));
const variantOptions = computed(() => props.variants.map((value, id) => ({ id, value: value.name })));
const autoDetailOptions = computed(() =>
  props.autoDetails.length ? props.autoDetails.map((value) => ({ id: value.nvic, value: value.name })) : undefined
);

const kilometers = ref('');
const vehicleInfoModalOpen = ref(false);

function onChangeYear(event: Option | Option[]) {
  selectedYear.value = unwrap(event, { id: '', value: '' });
  selectedManufacturer.value = undefined;
  selectedModel.value = undefined;
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  reload(['manufacturers', 'models', 'variants', 'autoDetails'], {
    year: selectedYear.value.value,
  });
}

function onChangeManufacturer(event: Option | Option[]) {
  selectedManufacturer.value = unwrap(event, { id: '', value: '' });
  selectedModel.value = undefined;
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  reload(['models', 'variants', 'autoDetails'], {
    year: selectedYear.value?.value,
    manufacturer: selectedManufacturer.value.id.toString(),
  });
}

function onChangeModel(event: Option | Option[]) {
  selectedModel.value = unwrap(event, { id: '', value: '' });
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  reload(['variants', 'autoDetails'], {
    year: selectedYear.value?.value,
    manufacturer: selectedManufacturer.value?.id.toString(),
    model: selectedModel.value.id.toString(),
  });
}

function onChangeVariant(event: Option | Option[]) {
  selectedVariant.value = unwrap(event, { id: '', value: '' });
  selectedVehicle.value = undefined;

  reload(['autoDetails'], {
    year: selectedYear.value?.value,
    manufacturer: selectedManufacturer.value?.id.toString(),
    model: selectedModel.value?.id.toString(),
    variant: selectedVariant.value.value,
  });
}

function onChangeVariantSelection(event: Option) {
  selectedVehicle.value = event;

  reload(
    ['autoDetailsSpecification'],
    {
      year: selectedYear.value?.value,
      manufacturer: selectedManufacturer.value?.id.toString(),
      model: selectedModel.value?.id.toString(),
      variant: selectedVariant.value?.value,
      nvic: event.id.toString(),
    },
    () => {
      kilometers.value = props.autoDetailsSpecification?.actualKilometers.toString() ?? '0';
    }
  );
}

function onUpdateKilometers() {
  router.reload({
    only: ['kilometersAdjustment'],
    data: {
      year: selectedYear?.value?.value,
      manufacturer: selectedManufacturer?.value?.id,
      model: selectedModel?.value?.id,
      variant: selectedVariant?.value?.value,
      averagekm: props.autoDetailsSpecification?.actualKilometers || 0,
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
        <!-- <NodKeyValueTable class="mb-8" :data="" /> -->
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
          :year-options="yearOptions"
          :manufacturer-options="manufacturerOptions"
          :model-options="modelOptions"
          :variant-options="variantOptions"
          :auto-detail-options="autoDetailOptions"
          :vehicle-details="getVehicleDetails(autoDetailsSpecification)"
          :trade-values="
            getTradeValues(
              autoDetails.find((a) => a.nvic === selectedVehicle?.id),
              kilometersAdjustment
            )
          "
          @update:year="onChangeYear"
          @update:manufacturer="onChangeManufacturer"
          @update:model="onChangeModel"
          @update:variant="onChangeVariant"
          @changed-variant-selection="onChangeVariantSelection"
          @clicked-update-kilometers="onUpdateKilometers"
          @clicked-info-icon="vehicleInfoModalOpen = !vehicleInfoModalOpen"
        />
      </div>
    </div>
  </div>
</template>
