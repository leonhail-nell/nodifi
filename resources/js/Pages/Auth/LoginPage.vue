<script setup lang="ts">
import useQuery from '@/Composables/useQuery';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { NodButton, NodInput, NodLogo, NodPassword, NodText } from '@positivegroup/nodifi-component-library';
import route from 'ziggy-js';

defineProps<{
  canResetPassword: boolean;
  status?: string;
}>();

defineOptions({ layout: PlainLayout });

const form = useForm({
  email: '',
  password: '',
  remember: false,
  type: useQuery('type'),
  redirect: useQuery('redirect'),
});

const submit = () => {
  form
    .transform((data) => ({
      ...data,
      remember: form.remember ? 'on' : '',
    }))
    .post(route('login'), {
      onFinish: () => form.reset('password'),
    });
};
</script>

<template>
  <Head title="Login" />

  <div class="bg-white nod-w-80 nod-max-w-full nod-rounded-lg nod-p-6 nod-shadow-lg">
    <div class="nod-mb-6 nod-flex nod-h-8 nod-justify-center">
      <NodLogo logo="nodifi" />
    </div>

    <div v-if="status" class="mb-6">
      <NodText type="body6">{{ status }}</NodText>
    </div>

    <form @submit.prevent="submit">
      <NodInput class="nod-mb-6" :error="form.errors.email" styles="filled" label="Email" v-model="form.email" />
      <NodPassword
        class="nod-mb-6"
        :error="form.errors.password"
        styles="filled"
        label="Password"
        v-model="form.password"
      />

      <div v-if="canResetPassword" class="nod-mb-6">
        <Link :href="route('password.request')">
          <NodText inline type="body6" class="hover:text-primary-2 nod-transition">Forgot your password?</NodText>
        </Link>
      </div>

      <NodButton :disabled="form.processing" text="Log in" size="large" />
    </form>
  </div>
</template>
