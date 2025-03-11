<script setup lang="ts">
  import ReactWrapper from '@/Components/React/ReactWrapper.vue';
  import { Head } from '@inertiajs/vue3';
  import { Contacts } from '@nodifi/ui';

  defineProps<{
    nodifiCloudAccessToken: string;
    teams: { [name: string]: App.Data.ContactData[] };
    referralHubPhoneNumber: string;
  }>();
</script>

<template>
  <Head title="Contacts" />

  <ReactWrapper
    :token="nodifiCloudAccessToken"
    :component="Contacts"
    :data="{ teams, referralHubPhoneNumber }"
  />
</template>
