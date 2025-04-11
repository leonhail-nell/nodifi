<script setup lang="ts">
  import { Logo } from '@/Components/Afx';
  import Button from 'primevue/button';
  import InputText from 'primevue/inputtext';
  import Password from 'primevue/password';

  withDefaults(
    defineProps<{
      email: string;
      password: string;
      confirmPassword: string;
      loading?: boolean;
      disabled?: boolean;
      inputError?: string;
      passwordError?: string;
      confirmPasswordError?: string;
    }>(),
    {
      loading: false,
      disabled: false,
      inputError: undefined,
      passwordError: undefined,
      confirmPasswordError: undefined,
    }
  );

  defineEmits<{
    (e: 'submit-clicked'): void;
    (e: 'afx-image-clicked'): void;
    (e: 'update:email', email?: string): void;
    (e: 'update:password', password?: string): void;
    (e: 'update:confirm-password', confirmPassword: string): void;
  }>();
</script>

<template>
  <div class="relative flex h-full grow flex-col items-center justify-center overflow-auto">
    <div class="w-full max-w-[552px] p-10">
      <div class="mb-4 w-52">
        <Logo
          class="cursor-pointer"
          @click.prevent="$emit('afx-image-clicked')"
          logo="asset-finance-exchange-dark"
        />
      </div>

      <form class="space-y-4">
        <p class="leading-1 text-2xl font-medium">Reset your password</p>
        <p class="text-sm font-light">Please enter your email address and new password</p>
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
          </div>
          <label
            for="first-name"
            class="block select-none text-sm font-medium leading-6 text-gray-900"
            >New Password</label
          >
          <div class="mt-2">
            <Password
              :model-value="password"
              @update:model-value="$emit('update:password', $event)"
              class="w-full"
              :class="{
                'p-invalid': passwordError,
              }"
              :disabled="disabled"
              id="password"
              toggle-mask
              :feedback="false"
              autocomplete="current-password"
              input-class="w-full"
            />
            <small
              class="p-error"
              id="password-error"
              >{{ passwordError || '&nbsp;' }}</small
            >
          </div>
          <label
            for="first-name"
            class="block select-none text-sm font-medium leading-6 text-gray-900"
            >Confirm New Password</label
          >
          <div class="mt-2">
            <Password
              :model-value="confirmPassword"
              @update:model-value="$emit('update:confirm-password', $event)"
              class="w-full"
              :class="{
                'p-invalid': confirmPasswordError,
              }"
              :disabled="disabled"
              id="confirm"
              toggle-mask
              :feedback="false"
              autocomplete="current-password"
              input-class="w-full"
            />
            <small
              class="p-error"
              id="password-error"
              >{{ confirmPasswordError || '&nbsp;' }}</small
            >
          </div>
        </div>

        <div class="flex w-full flex-row justify-between">
          <Button
            type="submit"
            label="Reset Password"
            :disabled="disabled"
            @click.prevent="$emit('submit-clicked')"
            id="resetButton"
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
