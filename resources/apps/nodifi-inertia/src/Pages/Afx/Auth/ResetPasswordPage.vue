<script setup lang="ts">
import { ResetPassword } from '@/Components/Afx';
import { PlainLayout } from '@/Layouts';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

defineOptions({ layout: PlainLayout });

const props = defineProps<{
  email: string;
  token: string;
}>();

const form = useForm({
  token: props.token,
  email: props.email,
  password: '',
  password_confirmation: '',
});
</script>

<template>
  <Head title="Reset Password" />

  <ResetPassword
    v-model:email="form.email"
    v-model:password="form.password"
    v-model:confirm-password="form.password_confirmation"
    @submit-clicked="
      form.post(route('password.update'), { onFinish: () => form.reset('password', 'password_confirmation') })
    "
    :disabled="form.processing"
    :loading="form.processing"
    :input-error="form.errors.email"
    :password-error="form.errors.password"
    :confirm-password-error="form.errors.password_confirmation"
  />
</template>
