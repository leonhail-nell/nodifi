<script setup lang="ts">
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { NodButton, NodInput, NodLogo } from '@positivegroup/nodifi-component-library';
import route from 'ziggy-js';

const props = defineProps<{
  email: string;
  token: string;
}>();

defineOptions({ layout: PlainLayout });

const form = useForm({
  token: props.token,
  email: props.email,
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post(route('password.update'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
};
</script>

<template>
  <Head title="Forgot Password" />

  <div class="bg-white nod-w-80 nod-max-w-full nod-rounded-lg nod-p-6 nod-shadow-lg">
    <div class="nod-mb-6 nod-flex nod-h-8 nod-justify-center">
      <NodLogo logo="nodifi" />
    </div>

    <form @submit.prevent="submit">
      <NodInput class="nod-mb-6" :error="form.errors.email" styles="filled" label="Email" v-model="form.email" />
      <NodInput
        class="nod-mb-6"
        :error="form.errors.password"
        styles="filled"
        label="New Password"
        type="password"
        v-model="form.password"
      />
      <NodInput
        class="nod-mb-6"
        :error="form.errors.password_confirmation"
        styles="filled"
        label="Confirm New Password"
        type="password"
        v-model="form.password_confirmation"
      />

      <NodButton :disabled="form.processing" text="Reset Password" size="large" />
    </form>
  </div>
</template>
