<script setup lang="ts">
import { ConfirmPassword } from '@/Components';
import PlainLayout from '@/Layouts/PlainLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

defineOptions({
  layout: PlainLayout,
});

const form = useForm({
  password: '',
});

const handleSubmit = () => {
  form.post(route('password.confirm'));
};
</script>

<template>
  <Head title="Confirm Password" />

  <ConfirmPassword
    v-model:password="form.password"
    :password-error="form.errors.password"
    :disabled="form.processing"
    :loading="form.processing"
    @submit-clicked="handleSubmit"
  />
</template>
