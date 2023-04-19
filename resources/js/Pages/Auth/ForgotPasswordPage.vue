<script setup lang="ts">
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { NodButton, NodInput, NodLogo, NodText } from '@positivegroup/nodifi-component-library';
import route from 'ziggy-js';

defineProps({
  status: String,
});

defineOptions({ layout: PlainLayout });

const form = useForm({
  email: '',
});

const submit = () => {
  form.post(route('password.email'));
};
</script>

<template>
  <Head title="Forgot Password" />

  <div class="bg-white nod-w-80 nod-max-w-full nod-rounded-lg nod-p-6 nod-shadow-lg">
    <div class="nod-mb-6 nod-flex nod-h-8 nod-justify-center">
      <NodLogo logo="nodifi" />
    </div>

    <div class="mb-6">
      <NodText type="body6">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset
        link that will allow you to choose a new one.
      </NodText>
    </div>

    <div v-if="status" class="mb-6">
      <NodText type="body6">{{ status }}</NodText>
    </div>

    <form @submit.prevent="submit">
      <NodInput class="nod-mb-6" :error="form.errors.email" styles="filled" label="Email" v-model="form.email" />
      <NodButton :disabled="form.processing" text="Reset Password" size="large" />
    </form>
  </div>
</template>
