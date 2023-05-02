<script setup lang="ts">
import useSharedData from '@/Composables/useSharedData';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { isLogo } from '@/Types/guards';
import { Head, useForm } from '@inertiajs/vue3';
import { NodResetPassword } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';

const props = defineProps<{
  email: string;
  token: string;
}>();

defineOptions({ layout: PlainLayout });

const { tenant } = useSharedData();

const form = useForm({
  token: props.token,
  email: props.email,
  password: '',
  password_confirmation: '',
});

const submit = (email: string, password: string, password_confirmation: string) => {
  form
    .transform((data) => ({
      ...data,
      email,
      password,
      password_confirmation,
    }))
    .post(route('password.update'), {
      onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
  <Head title="Forgot Password" />

  <NodResetPassword
    :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'"
    :email="form.email"
    :email-error="form.errors.email ?? ''"
    :password-error="form.errors.password ?? ''"
    :confirm-password-error="form.errors.password_confirmation ?? ''"
    body=""
    :disabled="form.processing"
    @submitted="submit"
  />
</template>
