<script setup lang="ts">
  import { convertMonthsToYearsAndMonths, formatDate } from '@/Services/string';
  import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
  import Chip from 'primevue/chip';
  import Column from 'primevue/column';
  import ColumnGroup from 'primevue/columngroup';
  import DataTable from 'primevue/datatable';
  import Row from 'primevue/row';
  import { computed } from 'vue';

  const props = defineProps<{
    person: App.Data.Applications.PersonData & {
      incomes: App.Data.Applications.IncomeData[];
      occupancies: App.Data.Applications.OccupancyData[];
      details?: App.Data.Applications.RoleData;
    };
  }>();

  const totalOccupancyTerm = computed(() => {
    return props.person.occupancies.reduce((acc, curr) => acc + (curr.estimatedTermInMonths || 0), 0);
  });
</script>

<template>
  <div class="mt-12">
    <p class="mb-6 text-2xl font-bold">Address History</p>

    <DataTable :value="person.occupancies">
      <Column
        field="residentialSituation"
        header="Situation"
      ></Column>
      <Column
        field="address"
        header="Address"
      >
        <template #body="{ data }">
          {{ data.address }}
        </template>
      </Column>
      <Column
        field="startDate"
        header="Start Date"
      >
        <template #body="{ data }">
          {{ formatDate('dd/MM/yyyy', data.startDate) }}
        </template>
      </Column>
      <Column
        field="endDate"
        header="End Date"
      >
        <template #body="{ data }">
          {{
            data.occupancySituation === NodifiEnumValuesOccupancySituation.Current
              ? NodifiEnumValuesOccupancySituation.Current
              : formatDate('dd/MM/yyyy', data.endDate)
          }}
        </template>
      </Column>
      <Column
        field="estimatedTermInMonths"
        header="Time"
      >
        <template #body="{ data }"> {{ convertMonthsToYearsAndMonths(data.estimatedTermInMonths) }}</template>
      </Column>
      <ColumnGroup type="footer">
        <Row>
          <Column
            footer="Total: "
            :colspan="4"
            footer-style="text-align: right"
          />
          <Column :footer="convertMonthsToYearsAndMonths(totalOccupancyTerm)" />
        </Row>
      </ColumnGroup>
      <template #empty>
        <div class="flex justify-center">
          <Chip label="No address history found" />
        </div>
      </template>
    </DataTable>
  </div>
</template>
