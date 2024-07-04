<script setup lang="ts">
import { ForgotPassword, PageContent, PageFooterTerms, Sidebar } from '@/Components/Afx';
import { PlainLayout } from '@/Layouts';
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

const form = useForm({
  email: '',
});

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Forgot Password" />

  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col">
      <PageContent>
        <ForgotPassword
          v-model:email="form.email"
          :input-error="form.errors.email"
          :loading="form.processing"
          :disabled="form.processing"
          :status="status"
          @submit-clicked="form.post(route('password.email'))"
        />
      </PageContent>

      <PageFooterTerms />
    </div>
  </div>
</template>
