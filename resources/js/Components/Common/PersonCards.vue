<script setup lang="ts">
import Badge from 'primevue/badge';
import Card from 'primevue/card';

const props = defineProps<{
  people: App.Data.Applications.PersonData[];
  selected: App.Data.Applications.PersonData | App.Data.Applications.ApplicationData;
  application?: App.Data.Applications.ApplicationData;
  grouped?: boolean;
}>();

const emit = defineEmits<{
  (event: 'select', payload?: App.Data.Applications.PersonData | App.Data.Applications.ApplicationData): void;
}>();

const isSelected = (personId: number) => props.selected.id === personId;
</script>

<template>
  <div class="col-span-12 grid grid-cols-6 gap-6 md:grid-cols-12">
    <Card
      v-if="grouped && people.length > 1"
      class="col-span-4 transition-all hover:cursor-pointer hover:drop-shadow-md"
      :class="isSelected(application?.id as number) && '!bg-primary-500'"
      @click="emit('select', application)"
    >
      <template #title>
        <p :class="isSelected(application?.id as number) && 'text-white'">Household</p>
      </template>
    </Card>

    <Card
      v-for="person in people"
      :key="person.id"
      class="col-span-6 transition-all hover:cursor-pointer hover:drop-shadow-md xl:col-span-4"
      :class="isSelected(person.id) && '!bg-primary-500'"
      @click="emit('select', person)"
    >
      <template #title>
        <div class="flex flex-row items-center justify-between">
          <div class="text-xl font-medium text-gray-900" :class="isSelected(person.id) && 'text-white'">
            {{ person.fullname }}
          </div>
          <Badge
            v-if="person.parentPartKind"
            class="border border-white !leading-5"
            :class="isSelected(person.id) && 'border border-white'"
            :value="person.parentPartKind?.name"
          ></Badge>
        </div>
      </template>
      <template #content>
        <div class="flex flex-col justify-between overflow-hidden xl:flex-row">
          <div class="flex flex-col">
            <p class="text-lg text-gray-500" :class="isSelected(person.id) && 'text-white'">
              {{ person.mobileNumber }}
            </p>
            <p
              v-if="person.otherNumber"
              class="mt-2 text-lg text-gray-500"
              :class="isSelected(person.id) && 'text-white'"
            >
              {{ person.otherNumber }}
            </p>
          </div>
          <div class="flex-2 text-lg text-gray-500" :class="isSelected(person.id) && 'text-white'">
            {{ person.email }}
          </div>
        </div>
      </template>
    </Card>
  </div>
</template>
