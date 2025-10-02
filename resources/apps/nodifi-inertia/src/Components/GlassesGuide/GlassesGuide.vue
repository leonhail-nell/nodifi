<script setup lang="ts">
  import { CarDetailsSkeleton } from '@/Components';
  import type { TradeTableData } from '@/Services/glassGuide';
  import type { Option } from '@/Types';
  import { InformationCircleIcon } from '@heroicons/vue/20/solid';
  import Button from 'primevue/button';
  import Column from 'primevue/column';
  import DataTable from 'primevue/datatable';
  import Dropdown from 'primevue/dropdown';
  import InputNumber from 'primevue/inputnumber';
  import Listbox from 'primevue/listbox';

  defineProps<{
    year: Option | undefined;
    manufacturer: Option | undefined;
    model: Option | undefined;
    variant: Option | undefined;
    selectedVehicle: Option | undefined;
    kilometers: number;
    yearOptions: Option[];
    manufacturerOptions?: Option[];
    modelOptions?: Option[];
    variantOptions?: Option[];
    tradeValues?: TradeTableData[];
    autoDetailOptions?: Option[] | undefined;
    autoDetailSelection?: App.Data.GlassGuide.AutoDetailsData;
    vehicleDetails?: {
      imageUrl: string;
      nvic: string;
      manufacturer: string;
      model: string;
      newPrice: string;
    };
  }>();

  const emits = defineEmits<{
    (e: 'changed-year', value: Option): void;
    (e: 'changed-manufacturer', value: Option): void;
    (e: 'changed-model', value: Option): void;
    (e: 'changed-variant', value: Option): void;
    (e: 'changed-variant-selection', value: Option): void;
    (e: 'update:year', event: Option): void;
    (e: 'update:manufacturer', event: Option): void;
    (e: 'update:model', event: Option): void;
    (e: 'update:variant', event: Option): void;
    (e: 'update:kilometers', event: string | number): void;
    (e: 'clicked-update-kilometers'): void;
    (e: 'clicked-info-icon'): void;
  }>();
</script>

<template>
  <div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 rounded-md bg-white p-6 drop-shadow-md lg:col-span-5">
      <div class="flex flex-col space-y-4">
        <div>
          <div class="mb-2 font-bold">Year</div>
          <Dropdown
            class="w-full"
            placeholder="Year"
            :options="yearOptions"
            option-label="value"
            :model-value="year"
            @update:model-value="emits('update:year', $event)"
          />
        </div>
        <div>
          <div class="mb-2 font-bold">Manufacturer</div>
          <Dropdown
            class="w-full"
            placeholder="Manufacturer"
            :options="manufacturerOptions"
            option-label="value"
            :disabled="manufacturerOptions?.length === 0"
            :model-value="manufacturer"
            @update:model-value="emits('update:manufacturer', $event)"
          />
        </div>
        <div>
          <div class="mb-2 font-bold">Model</div>
          <Dropdown
            class="w-full"
            placeholder="Model"
            :options="modelOptions"
            option-label="value"
            :disabled="modelOptions?.length === 0"
            :model-value="model"
            @update:model-value="emits('update:model', $event)"
          />
        </div>
        <div>
          <div class="mb-2 font-bold">Variant</div>
          <Dropdown
            class="w-full"
            placeholder="Variant"
            :options="variantOptions"
            option-label="value"
            :disabled="variantOptions?.length === 0"
            :model-value="variant"
            @update:model-value="emits('update:variant', $event)"
          />
        </div>
        <div>
          <div class="mb-2 font-bold">Select vehicle</div>
          <Listbox
            class="!text-sm"
            filter
            list-style="max-height:300px;min-height:300px;"
            :options="autoDetailOptions"
            :disabled="!autoDetailOptions || autoDetailOptions.length === 0"
            :selected-option="autoDetailSelection"
            option-label="value"
            enable-copy
            :model-value="selectedVehicle"
            empty-message="No vehicles for current selection"
            @update:model-value="emits('changed-variant-selection', $event)"
          />
        </div>
      </div>
    </div>
    <CarDetailsSkeleton
      v-if="!selectedVehicle"
      class="col-span-7"
    />
    <div
      v-if="selectedVehicle"
      class="col-span-12 rounded-md bg-white p-6 drop-shadow-md lg:col-span-7 lg:max-w-xl"
    >
      <div class="w-full self-center justify-self-center">
        <div
          v-if="vehicleDetails?.imageUrl"
          class="relative"
        >
          <div class="h-80 max-h-96 min-h-80 w-full overflow-hidden rounded-t-lg bg-gray-300">
            <img
              v-if="vehicleDetails.imageUrl"
              class="aspect-auto h-full w-full object-cover"
              :src="vehicleDetails.imageUrl"
              @error="($event.target as HTMLImageElement).src = '/assets/img/no-image.png'"
            />
          </div>
          <div
            class="absolute right-3 top-3 cursor-pointer rounded-full bg-white p-1 drop-shadow-lg"
            @click="$emit('clicked-info-icon')"
          >
            <component
              :is="InformationCircleIcon"
              class="h-8 w-8"
            ></component>
          </div>
        </div>
      </div>
      <div>
        <div>
          <div class="mb-4 flex w-full flex-col sm:flex-row">
            <div class="flex w-full rounded-b-md bg-primary-500 text-white">
              <div
                v-if="vehicleDetails?.manufacturer"
                class="w-full grow p-3 sm:w-auto sm:grow-0"
              >
                <div class="text-xs font-light">Manufacturer</div>
                <div>
                  {{ vehicleDetails.manufacturer || '&nbsp;' }}
                </div>
              </div>
              <div
                v-if="vehicleDetails?.model"
                class="w-full grow p-3 sm:w-auto sm:grow-0"
              >
                <div class="text-xs font-light">Model</div>
                <div>
                  {{ vehicleDetails.model || '&nbsp;' }}
                </div>
              </div>
              <div
                v-if="vehicleDetails?.nvic"
                class="w-full grow p-3 sm:w-auto sm:grow-0"
              >
                <div class="text-xs font-light">NVIC</div>
                <div>
                  {{ vehicleDetails.nvic || '&nbsp;' }}
                </div>
              </div>
              <div
                v-if="vehicleDetails?.model"
                class="w-full grow p-3 sm:w-auto sm:grow-0"
              >
                <div class="text-xs font-light">RRP</div>
                <div>$ {{ vehicleDetails.newPrice || '&nbsp;' }}</div>
              </div>
            </div>
          </div>
          <div class="mx-auto my-4 w-56 sm:ml-auto sm:mr-0 sm:mt-0">
            <div
              class="p-inputgroup flex !text-xs"
              v-if="vehicleDetails"
            >
              <InputNumber
                :model-value="Number(kilometers)"
                @update:model-value="emits('update:kilometers', $event)"
                :min="0"
                :max="999999"
                :disabled="!vehicleDetails"
                input-id="integeronly"
                placeholder="Kilometers"
              />
              <Button
                label="Update"
                :disabled="!vehicleDetails"
                @click="$emit('clicked-update-kilometers')"
              />
            </div>
            <div
              class="text-right text-sm text-gray-500"
              v-if="vehicleDetails"
            >
              <small>Enter the vehicle Km's to update table</small>
            </div>
          </div>
          <DataTable
            class="!text-base"
            :value="tradeValues"
            row-group-mode="subheader"
            group-rows-by="test"
            striped-rows
          >
            <Column field="key"></Column>
            <Column
              field="tradeLow"
              header="Trade Low"
            ></Column>
            <Column
              field="trade"
              header="Trade"
            ></Column>
            <Column
              field="retailValue"
              header="Trade High"
            ></Column>
          </DataTable>
        </div>
      </div>
    </div>
  </div>
</template>
