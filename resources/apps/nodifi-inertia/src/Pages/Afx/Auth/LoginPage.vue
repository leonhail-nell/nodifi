<script setup lang="ts">
import { Login, PageContent, PageFooterTerms, Sidebar } from '@/Components/Afx';
import { useQuery } from '@/Composables';
import { PlainLayout } from '@/Layouts';
import { Head, router, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

defineProps<{
  canResetPassword: boolean;
  status?: string;
}>();

defineOptions({ layout: PlainLayout });

const form = useForm({
  email: '',
  password: '',
  remember: true,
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

  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col overflow-auto">
      <PageContent>
        <Login
          v-model:email="form.email"
          v-model:password="form.password"
          v-model:remember-me="form.remember"
          :input-error="form.errors.email"
          :password-error="form.errors.password"
          :disabled="form.processing"
          :loading="form.processing"
          :status="status"
          @submit-clicked="submit"
          @forgot-password-clicked="router.visit(route('password.request'))"
        />
      </PageContent>

      <PageFooterTerms />
    </div>
  </div>
</template>
