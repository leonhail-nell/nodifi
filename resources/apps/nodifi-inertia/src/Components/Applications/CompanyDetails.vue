<script setup lang="ts">
import { GridItem } from '@/Components';
import { formatDate } from '@/Services/string';

defineProps<{
  application: App.Data.Applications.ApplicationData;
  company: App.Data.Applications.BusinessData;
}>();
</script>

<template>
  <p class="mb-6 text-2xl font-bold">{{ application.name }}</p>

  <div class="my-4 grid grid-cols-4 gap-6">
    <GridItem title="ABN" :value="company.abnNumber" />
    <GridItem title="ACN" :value="company.acnNumber" />
    <GridItem title="Registered Business Name" :value="company.registeredBusinessName" />
    <GridItem title="Nature of Business" :value="company.natureOfBusiness" />
    <GridItem title="Date Registered ABN" :value="formatDate('dd/MM/yyyy', company.dateRegisteredAbn)" />
    <GridItem title="Date Registered GST" :value="formatDate('dd/MM/yyyy', company.dateRegisteredGst)" />
    <GridItem title="Address" :value="company.address || '-'" />
  </div>
</template>
