<script setup lang="ts">
import { ConfirmPassword, PageContent, PageFooterTerms, Sidebar } from '@/Components/Afx';
import { PlainLayout } from '@/Layouts';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';

defineOptions({ layout: PlainLayout });

const form = useForm({
  password: '',
});

const handleSubmit = () => {
  form.post(route('password.confirm'));
};
</script>

<template>
  <Head title="Confirm Password" />

  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col">
      <PageContent>
        <ConfirmPassword
          v-model:password="form.password"
          :password-error="form.errors.password"
          :disabled="form.processing"
          :loading="form.processing"
          @submit-clicked="handleSubmit"
        />
      </PageContent>

      <PageFooterTerms />
    </div>
  </div>
</template>
