<script lang="ts" setup>
defineProps<{
  contact: App.Data.ContactData;
}>();
</script>

<template>
  <div class="p-8 text-center">
    <img class="mx-auto h-56 w-56 rounded-full border-2 border-solid border-gray-200" :src="contact.image" alt="" />
    <h3 class="mt-6 break-words text-xl font-semibold leading-7 tracking-tight text-gray-900">{{ contact.name }}</h3>
    <p class="text-gray-600">{{ contact.role }}</p>
    <p class="break-words text-lg leading-6 text-gray-600">
      <a :href="'mailto:' + contact.email">{{ contact.email }}</a>
    </p>
    <p v-if="contact.phone" class="text-lg leading-6 text-gray-600">
      <a :href="'tel:' + contact.phone">{{ contact.phone }}</a>
    </p>
  </div>
</template>
