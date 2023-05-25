<script setup lang="ts">
import { ForgotPassword } from '@/Components';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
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

const form = useForm({
  email: '',
});
</script>

<template>
  <Head title="Forgot Password" />

  <ForgotPassword
    v-model:email="form.email"
    :input-error="form.errors.email"
    :loading="form.processing"
    :disabled="form.processing"
    :status="status"
    @submit-clicked="form.post(route('password.email'))"
  />
</template>
