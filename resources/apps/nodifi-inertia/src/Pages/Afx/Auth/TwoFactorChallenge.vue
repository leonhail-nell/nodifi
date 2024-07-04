<script setup lang="ts">
import { PageContent, PageFooterTerms, Sidebar, TwoFactorAuthentication } from '@/Components/Afx';
import { PlainLayout } from '@/Layouts';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: PlainLayout });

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

  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col">
      <PageContent>
        <TwoFactorAuthentication
          v-model:code="form.code"
          v-model:recovery_code="form.recoveryCode"
          :code-error="form.errors.code"
          :recovery-code-error="form.errors.recoveryCode"
          :disabled="form.processing"
          :loading="form.processing"
          @submit-clicked="onSubmit"
        />
      </PageContent>

      <PageFooterTerms />
    </div>
  </div>
</template>
