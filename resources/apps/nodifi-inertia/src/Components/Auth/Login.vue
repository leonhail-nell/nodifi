<script setup lang="ts">
  import { Logo } from '@/Components';
  import { useSharedData } from '@/Composables';
  import { isLogo } from '@/Services/logo';
  import Button from 'primevue/button';
  import Checkbox from 'primevue/checkbox';
  import InputText from 'primevue/inputtext';
  import Password from 'primevue/password';
  import ProgressBar from 'primevue/progressbar';

  const { tenant } = useSharedData();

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
    (e: 'update:password', password: string): void;
    (e: 'update:remember-me', checked: boolean): void;
  }>();

  function oAuthLogin(provider: string) {
    window.location.href = `/login/${provider}`;
  }
</script>

<template>
  <div class="flex min-h-full">
    <div class="flex min-w-full flex-col justify-center px-0 py-12 sm:px-6 lg:min-w-5/12 lg:px-24">
      <div class="w-full sm:mx-auto sm:min-w-96 sm:max-w-md">
        <div class="relative overflow-hidden bg-white px-6 py-12 shadow sm:rounded-lg">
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
            <div class="sm:col-span-3">
              <label
                for="first-name"
                class="block select-none text-sm font-medium leading-6 text-gray-900"
                >Username or Email address</label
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

            <div class="sm:col-span-3">
              <label
                for="first-name"
                class="block select-none text-sm font-medium leading-6 text-gray-900"
                >Password</label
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
            </div>

            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <Checkbox
                  :model-value="rememberMe"
                  @update:model-value="$emit('update:remember-me', $event)"
                  binary
                  :disabled="disabled"
                />
                <label
                  for="remember-me"
                  class="ml-3 block text-sm leading-6 text-gray-900"
                  >Remember me</label
                >
              </div>

              <div class="text-sm leading-6">
                <a
                  href=""
                  @click.prevent="$emit('forgot-password-clicked')"
                  class="cursor-pointer select-none font-semibold text-primary-700 transition-all hover:text-primary-500 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
                  id="forgotPasswordLink"
                  >Forgot your password?</a
                >
              </div>
            </div>

            <div class="grid text-xs">
              <Button
                type="submit"
                label="Sign In"
                :disabled="disabled"
                @click.prevent="$emit('submit-clicked')"
                id="submitLoginButton"
              />
            </div>
          </form>

          <div class="relative mt-10">
            <div
              class="absolute inset-0 flex items-center"
              aria-hidden="true"
            >
              <div class="w-full border-t border-gray-200" />
            </div>
            <div class="relative flex justify-center text-sm font-medium leading-6">
              <span class="bg-white px-6 text-gray-900">Or continue with</span>
            </div>
          </div>

          <div class="mt-6 grid grid-cols-1 gap-4 text-xs">
            <Button
              severity="info"
              text
              raised
              label="MyCRM"
              @click.prevent="oAuthLogin('okta')"
            >
              <div class="flex w-full items-center justify-center">
                <div class="w-24">
                  <Logo logo="mycrm" />
                </div>
              </div>
            </Button>
            <Button
              severity="info"
              text
              raised
              label="NodifiCRM"
              @click.prevent="oAuthLogin('salesforce')"
            >
              <div class="flex w-full items-center justify-center">
                <div class="w-24">
                  <Logo logo="nodifi_crm" />
                </div>
              </div>
            </Button>
          </div>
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
