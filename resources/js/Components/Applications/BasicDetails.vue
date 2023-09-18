<script setup lang="ts">
import { GridItem } from '@/Components';
import { formatDate } from '@/Services/string';

defineProps<{
  person: App.Data.Applications.PersonData;
}>();
</script>

<template>
  <div class="my-4 grid grid-cols-4 gap-6">
    <GridItem title="Mobile Number" :value="person.mobileNumber" />
    <GridItem v-if="person.otherNumber" title="Other Phone" :value="person.otherNumber" />
    <GridItem title="Email" :value="person.email" />
    <GridItem title="Date of Birth" :value="formatDate('dd/MM/yyyy', person.dateOfBirth)" />
  </div>
</template>
