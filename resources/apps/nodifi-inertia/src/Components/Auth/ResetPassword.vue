<script setup lang="ts">
  import { Logo } from '@/Components';
  import { useSharedData } from '@/Composables';
  import { isLogo } from '@/Services/logo';
  import Button from 'primevue/button';
  import InputText from 'primevue/inputtext';
  import Password from 'primevue/password';
  import ProgressBar from 'primevue/progressbar';

  const { tenant } = useSharedData();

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
    (e: 'update:email', email?: string): void;
    (e: 'update:password', password?: string): void;
    (e: 'update:confirm-password', confirmPassword: string): void;
  }>();
</script>

<template>
  <div class="flex min-h-full">
    <div class="flex min-w-full flex-col justify-center px-0 py-12 sm:px-6 lg:min-w-5/12 lg:px-24">
      <div class="w-full sm:mx-auto sm:min-w-96 sm:max-w-md">
        <div class="relative overflow-hidden bg-white px-6 py-12 shadow sm:rounded-lg sm:px-12">
          <div
            v-if="loading"
            class="absolute left-0 top-0 h-2 w-full rounded-2xl"
          >
            <ProgressBar
              mode="indeterminate"
              style="height: 2px"
            ></ProgressBar>
          </div>
          <div class="mb-12 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="mx-auto h-full w-52">
              <Logo :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'" />
            </div>
          </div>

          <form class="space-y-4">
            <div class="relative mt-10">
              <div
                class="absolute inset-0 flex items-center"
                aria-hidden="true"
              >
                <div class="w-full border-t border-gray-200" />
              </div>
              <div class="relative flex justify-center text-sm font-medium leading-6">
                <span class="select-none bg-white px-6 text-gray-900">Reset your password</span>
              </div>
            </div>
            <div class="text-center text-xs font-light">
              <p>Please enter your email address and new password</p>
            </div>

            <div class="sm:col-span-3">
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

            <div class="grid text-xs">
              <Button
                type="submit"
                label="Reset Password"
                :disabled="disabled"
                @click.prevent="$emit('submit-clicked')"
                id="resetButton"
              />
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="relative hidden flex-1 lg:block">
      <img
        class="absolute inset-0 h-full w-full object-cover"
        src="/assets/img/login-image.jpg"
        alt="Man on laptop making money"
      />
    </div>
  </div>
</template>
