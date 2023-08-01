<script setup lang="ts">
import { TwoFactorAuthentication } from '@/Components';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({
  layout: PlainLayout,
});

const form = useForm({
  code: '',
  recoveryCode: '',
});

const onSubmit = () => {
  form
    .transform((data) => {
      return {
        code: data.code,
        recovery_code: data.recoveryCode,
      };
    })
    .post('/two-factor-challenge');
};
</script>

<template>
  <Head title="Two Factor Authentication Code" />

  <TwoFactorAuthentication
    v-model:code="form.code"
    v-model:recovery_code="form.recoveryCode"
    :code-error="form.errors.code"
    :recovery-code-error="form.errors.recoveryCode"
    :disabled="form.processing"
    :loading="form.processing"
    @submit-clicked="onSubmit"
  />
</template>
