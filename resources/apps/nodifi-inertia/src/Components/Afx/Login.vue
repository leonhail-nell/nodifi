<script setup lang="ts">
  import { Logo } from '@/Components/Afx';
  import { isLogo } from '@/Services/logo';
  import Button from 'primevue/button';
  import InputText from 'primevue/inputtext';
  import Password from 'primevue/password';

  withDefaults(
    defineProps<{
      email: string;
      password: string;
      rememberMe: boolean;
      loading?: boolean;
      disabled?: boolean;
      inputError?: string;
      passwordError?: string;
      status?: string;
    }>(),
    {
      loading: false,
      disabled: false,
      inputError: undefined,
      passwordError: undefined,
      status: '',
    }
  );

  defineEmits<{
    (e: 'submit-clicked'): void;
    (e: 'secondary-button-clicked'): void;
    (e: 'forgot-password-clicked'): void;
    (e: 'update:email', email?: string): void;
    (e: 'update:password', password?: string): void;
    (e: 'update:remember-me', checked: boolean): void;
  }>();
</script>

<template>
  <div class="relative flex h-full flex-col items-center justify-center">
    <div class="w-full max-w-[552px] p-10">
      <div class="mb-4 w-52">
        <Logo :logo="isLogo('asset-finance-exchange-dark') ? 'asset-finance-exchange-dark' : 'nodifi'" />
      </div>

      <form class="w-full max-w-xl">
        <p class="leading-1 mb-4 text-2xl font-medium">Login</p>
        <div>
          <label
            for="first-name"
            class="block select-none text-sm leading-6 text-gray-900"
            >Email Address</label
          >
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

        <div>
          <label
            for="first-name"
            class="block select-none text-sm leading-6 text-gray-900"
            >Password</label
          >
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

        <div class="flex w-full flex-row justify-between">
          <div class="text-sm leading-6">
            <a
              href=""
              @click.prevent="$emit('forgot-password-clicked')"
              class="cursor-pointer select-none text-sm text-gray-400 hover:text-gray-600 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
              id="forgotPasswordLink"
              >Forgot password?</a
            >
          </div>
          <Button
            type="submit"
            label="Login"
            @click.prevent="$emit('submit-clicked')"
            id="submitLoginButton"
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
