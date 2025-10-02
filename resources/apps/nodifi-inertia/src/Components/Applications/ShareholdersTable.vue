<script setup lang="ts">
import Chip from 'primevue/chip';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';

defineProps<{
  people: App.Data.Applications.PersonData[];
}>();
</script>

<template>
  <div class="mt-12">
    <p class="mb-6 text-2xl font-bold">Shareholders</p>

    <DataTable :value="people">
      <Column field="parentPartKind.name" header="Entity Type" class="w-1/6"></Column>
      <Column field="fullname" header="Name" class="w-3/6" />
      <template #empty>
        <div class="flex justify-center">
          <Chip label="No shareholders found" />
        </div>
      </template>
    </DataTable>
  </div>
</template>
