<script setup lang="ts">
import { GlassesGuide } from '@/Components/GlassesGuide';
import useInertiaReloads from '@/Composables/useInertiaReloads';
import { getTradeValues, getVehicleDetails, getVehicleSpecifications } from '@/Services/glassGuide';
import { Option } from '@/Types/types';
import { Head, router } from '@inertiajs/vue3';
import { NodText } from '@positivegroup/nodifi-component-library';
import Dialog from 'primevue/dialog';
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

const { reload, data } = useInertiaReloads<App.Data.GlassGuide.GlassGuidePageRequestData>({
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
const selectedAutoDetails = computed(() => props.autoDetails.find((a) => a.nvic === selectedVehicle.value?.id));

const yearOptions = computed(() => props.years.map((value, id) => ({ id, value })));
const manufacturerOptions = computed(() => props.manufacturers.map((value) => ({ id: value.code, value: value.name })));
const modelOptions = computed(() => props.models.map((value) => ({ id: value.code, value: value.name })));
const variantOptions = computed(() => props.variants.map((value, id) => ({ id, value: value.name })));
const autoDetailOptions = computed(() =>
  props.autoDetails.length ? props.autoDetails.map((value) => ({ id: value.nvic, value: value.name })) : undefined
);

const kilometers = ref(0);
const vehicleInfoModalOpen = ref(false);

function onChangeYear(event: Option) {
  selectedYear.value = event;
  selectedManufacturer.value = undefined;
  selectedModel.value = undefined;
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  data.value.year = selectedYear.value.value;
  data.value.manufacturer = undefined;
  data.value.model = undefined;
  data.value.variant = undefined;
  data.value.nvic = undefined;

  reload(['manufacturers', 'models', 'variants', 'autoDetails', 'autoDetailsSpecification']);
}

function onChangeManufacturer(event: Option) {
  selectedManufacturer.value = event;
  selectedModel.value = undefined;
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  data.value.manufacturer = String(event.id);
  data.value.model = undefined;
  data.value.variant = undefined;
  data.value.nvic = undefined;

  reload(['models', 'variants', 'autoDetails']);
}

function onChangeModel(event: Option) {
  selectedModel.value = event;
  selectedVariant.value = undefined;
  selectedVehicle.value = undefined;

  data.value.model = String(event.id);
  data.value.variant = undefined;
  data.value.nvic = undefined;

  reload(['variants', 'autoDetails']);
}

function onChangeVariant(event: Option) {
  selectedVariant.value = event;
  selectedVehicle.value = undefined;

  data.value.variant = String(event.value);
  data.value.nvic = undefined;

  reload(['autoDetails']);
}

function onChangeVariantSelection(event: Option) {
  if (!event) {
    return;
  }

  selectedVehicle.value = event;

  data.value.nvic = selectedAutoDetails.value?.nvic;

  reload(['autoDetailsSpecification'], () => {
    kilometers.value = props.autoDetailsSpecification?.calculatedKilometers ?? 0;
  });
}

function onUpdateKilometers() {
  router.reload({
    only: ['kilometersAdjustment'],
    data: {
      year: selectedYear?.value?.value,
      manufacturer: selectedManufacturer?.value?.id,
      model: selectedModel?.value?.id,
      variant: selectedVariant?.value?.value,
      averagekm: props.autoDetailsSpecification?.calculatedKilometers || 0,
      actualkm: kilometers.value || 0,
      nvic: selectedVehicle.value?.id,
    },
  });
}
</script>

<template>
  <div>
    <Head title="Glass's Guide" />
    <div class="grid grid-cols-6 gap-4 md:grid-cols-12">
      <div class="col-span-12">
        <div class="text-3xl font-bold text-gray-800">Glass's Guide</div>
      </div>
      <section class="col-span-12">
        <Dialog
          class="!bg-white !p-6"
          :visible="vehicleInfoModalOpen"
          :closable="true"
          modal
          @update:visible="vehicleInfoModalOpen = false"
          header="Vehicle Specifications"
        >
          <template #default>
            <div class="grid max-w-3xl grid-cols-1 gap-x-6 gap-y-3 md:grid-cols-2">
              <div v-for="([key, value], idx) in getVehicleSpecifications(autoDetailsSpecification)" :key="idx">
                <div class="flex flex-row">
                  <div class="w-1/2">
                    <NodText class="text-neutral-dark-1" type="display6">{{ key }}</NodText>
                  </div>
                  <div class="w-1/2 text-left">
                    <NodText class="text-neutral-dark-1" type="heading5">{{ value }}</NodText>
                  </div>
                </div>
              </div>
            </div>
          </template>
          <template #footer>
            <br />
          </template>
        </Dialog>
        <GlassesGuide
          :year="selectedYear"
          :manufacturer="selectedManufacturer"
          :model="selectedModel"
          :variant="selectedVariant"
          :selected-vehicle="selectedVehicle"
          v-model:kilometers="kilometers"
          :year-options="yearOptions"
          :manufacturer-options="manufacturerOptions"
          :model-options="modelOptions"
          :variant-options="variantOptions"
          :auto-detail-options="autoDetailOptions"
          :vehicle-details="getVehicleDetails(autoDetailsSpecification)"
          :trade-values="getTradeValues(selectedAutoDetails, kilometersAdjustment)"
          @update:year="onChangeYear"
          @update:manufacturer="onChangeManufacturer"
          @update:model="onChangeModel"
          @update:variant="onChangeVariant"
          @changed-variant-selection="($event) => onChangeVariantSelection($event)"
          @clicked-update-kilometers="onUpdateKilometers"
          @clicked-info-icon="vehicleInfoModalOpen = !vehicleInfoModalOpen"
        />
      </section>
    </div>
  </div>
</template>
