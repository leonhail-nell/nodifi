<script lang="ts" setup>
defineProps<{
  contact: App.Data.ContactData;
}>();
</script>

<template>
  <div class="flex items-start justify-between">
    <img class="mx-auto h-56 w-56 rounded-md border border-gray-200 bg-gray-200" :src="contact.image" alt="" />
    <div class="flex flex-1 flex-col px-6">
      <h3 class="text-xl font-semibold leading-7 tracking-tight text-gray-900">{{ contact.name }}</h3>
      <p class="text-sm text-gray-400">{{ contact.role }}</p>
      <a class="mt-6 font-bold leading-6 text-gray-600" :href="'mailto:' + contact.email">{{ contact.email }}</a>
      <a v-if="contact.phone" class="leading-6 text-gray-400" :href="'tel:' + contact.phone">{{ contact.phone }}</a>
    </div>
  </div>
</template>
