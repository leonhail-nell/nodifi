<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { isLogo } from '@/Types/guards';
import { Head, useForm } from '@inertiajs/vue3';
import { NodForgotPassword } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';

withDefaults(
  defineProps<{
    status?: string;
  }>(),
  {
    status: '',
  }
);

defineOptions({ layout: PlainLayout });

const { tenant } = useSharedData();

const form = useForm({
  email: '',
});

const submit = (email: string) => {
  form
    .transform((data) => ({
      ...data,
      email,
    }))
    .post(route('password.email'));
};
</script>

<template>
  <Head title="Forgot Password" />

  <NodForgotPassword
    :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'"
    :email="form.email"
    :email-error="form.errors.email ?? ''"
    body="Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one."
    :status="status"
    :disabled="form.processing"
    @submitted="submit"
  />
</template>
