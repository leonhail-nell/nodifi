<script setup lang="ts">
  import { formatDate } from '@/Services/string';
  import {
    NodifiEnumKindsAsset,
    NodifiEnumValuesIncomeSituation,
    NodifiEnumValuesOccupancySituation,
  } from '@nodifi/types';
  import Checkbox from 'primevue/checkbox';
  import Chip from 'primevue/chip';
  import Column from 'primevue/column';
  import DataTable from 'primevue/datatable';

  defineProps<{
    people: App.Data.Applications.PersonData[];
  }>();

  const checkOwnsProperty = (id: string) =>
    ([NodifiEnumKindsAsset.InvestmentProperty, NodifiEnumKindsAsset.OwnerOccupied] as string[]).includes(id);
</script>

<template>
  <div class="mt-12">
    <p class="mb-6 text-2xl font-bold">Key People</p>

    <DataTable :value="people">
      <Column
        field="parentPartKind.name"
        header="Role"
        class="w-1/6"
      ></Column>
      <Column
        field="fullname"
        header="Name"
        class="w-1/6"
      />
      <Column
        header="Address"
        class="w-2/6"
      >
        <template #body="{ data }">
          {{
            data.occupancies.find(
              (o: App.Data.Applications.OccupancyData) =>
                o.occupancySituation === NodifiEnumValuesOccupancySituation.Current
            )?.address || '-'
          }}
        </template>
      </Column>
      <Column
        header="Appointment Date"
        class="w-1/6"
      >
        <template #body="{ data }">
          {{
            formatDate(
              'dd/MM/yyyy',
              data.incomes.find(
                (o: App.Data.Applications.IncomeData) => o.incomeSituation === NodifiEnumValuesIncomeSituation.Current
              )?.startDate
            )
          }}
        </template>
      </Column>
      <Column
        header="Owns Property"
        class="w-1/6"
      >
        <template #body="{ data }">
          <Checkbox
            :model-value="checkOwnsProperty(data.kind.id)"
            :binary="true"
            disabled
          />
        </template>
      </Column>
      <template #empty>
        <div class="flex justify-center">
          <Chip label="No people found" />
        </div>
      </template>
    </DataTable>
  </div>
</template>
