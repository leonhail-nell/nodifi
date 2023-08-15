<script setup lang="ts">
import { formatDate } from '@/Services/string';

defineProps<{
  person: App.Data.Applications.PersonData;
}>();
</script>

<template>
  <div class="my-4 grid grid-cols-4 gap-6">
    <div class="flex flex-col">
      <p class="text-sm italic text-gray-500">Mobile Number</p>
      <p class="font-bold">{{ person.mobileNumber }}</p>
    </div>
    <div v-if="person.otherNumber" class="flex flex-col">
      <p class="text-sm italic text-gray-500">Other Phone</p>
      <p class="font-bold">{{ person.otherNumber }}</p>
    </div>
    <div class="flex flex-col">
      <p class="text-sm italic text-gray-500">Email</p>
      <p class="font-bold">{{ person.email }}</p>
    </div>
    <div class="flex flex-col">
      <p class="text-sm italic text-gray-500">Date of Birth</p>
      <p class="font-bold">{{ formatDate('dd/MM/yyyy', person.dateOfBirth) }}</p>
    </div>
  </div>
</template>
