<script setup lang="ts">
import { useHttp } from '@/Composables/useHttp';
import useQuery from '@/Composables/useQuery';
import useSharedData from '@/Composables/useSharedData';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { NodLogin, isLogo } from '@positivegroup/nodifi-component-library';
import { route } from 'momentum-trail';
import { onMounted } from 'vue';

defineProps<{
  canResetPassword: boolean;
  status?: string;
}>();

defineOptions({ layout: PlainLayout });

const { tenant } = useSharedData();

const http = useHttp();

onMounted(async () => {
  const res = await http.get(route('api.v2.hello'));

  console.log(res.data);
});

const form = useForm({
  email: '',
  password: '',
  remember: false,
  type: useQuery('type'),
  redirect: useQuery('redirect'),
});

const submit = (email: string, password: string) => {
  form
    .transform((data) => ({
      ...data,
      email,
      password,
      remember: form.remember ? 'on' : '',
    }))
    .post(route('login'), {
      onFinish: () => form.reset('password'),
    });
};
</script>

<template>
  <Head title="Login" />

  <NodLogin
    :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'"
    :email="form.email"
    :password="form.password"
    :email-error="form.errors.email ?? ''"
    :password-error="form.errors.password ?? ''"
    :status="status"
    :can-reset-password="canResetPassword"
    :disabled="form.processing"
    @submitted="submit"
    @forgot-password-clicked="router.visit(route('password.request'))"
  />
</template>
