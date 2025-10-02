<script setup lang="ts">
  import { Logo } from '@/Components/Afx';
  import Button from 'primevue/button';
  import InputText from 'primevue/inputtext';

  withDefaults(
    defineProps<{
      email: string;
      loading?: boolean;
      disabled?: boolean;
      inputError?: string;
      status?: string;
    }>(),
    {
      loading: false,
      disabled: false,
      inputError: undefined,
      status: '',
    }
  );

  defineEmits<{
    (e: 'submit-clicked'): void;
    (e: 'update:email', email?: string): void;
  }>();

  function handleBack() {
    window.history.back();
  }
</script>

<template>
  <div class="relative flex h-full flex-col items-center justify-center">
    <div class="w-full max-w-[552px] p-10">
      <div class="mb-4 w-52">
        <Logo
          class="cursor-pointer"
          @click.prevent="handleBack"
          logo="asset-finance-exchange-dark"
        />
      </div>

      <form class="space-y-4">
        <p class="leading-1 text-2xl font-medium">Forgot password?</p>
        <p class="text-sm font-light">
          If you have forgotten your password you can enter your email address below to receive an email with
          instructions to reset your password.
        </p>
        <div>
          <label
            for="first-name"
            class="block select-none text-sm font-medium leading-6 text-gray-900"
            >Email address</label
          >
          <div class="mt-2">
            <InputText
              :model-value="email"
              @update:model-value="$emit('update:email', $event)"
              class="w-full"
              :class="{
                'p-invalid': inputError,
              }"
              :disabled="disabled"
              id="email"
              autocomplete="email"
              type="text"
            />
            <small
              class="p-error"
              id="input-error"
              >{{ inputError || '&nbsp;' }}</small
            >
            <small
              class="text-primary-400"
              id="input-status"
              >{{ status || '&nbsp;' }}</small
            >
          </div>
        </div>

        <div class="flex w-full flex-row justify-between">
          <Button
            label="Back"
            @click.prevent="handleBack"
            id="sendButton"
          />
          <Button
            type="submit"
            label="Send"
            :disabled="disabled"
            @click.prevent="$emit('submit-clicked')"
            id="sendButton"
            :pt="{
              root: {
                class: '!bg-afx-button !text-afx-primary hover:!bg-afx-primary hover:!text-black !border-none',
              },
              label: { class: '!text-sm !font-medium' },
            }"
          />
        </div>
      </form>
    </div>
  </div>
</template>
