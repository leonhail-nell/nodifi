<script setup lang="ts">
import { Logo } from '@/Components/index';
import useSharedData from '@/Composables/useSharedData';
import { isLogo } from '@/Services/logo';
import Button from 'primevue/button';
import Password from 'primevue/password';
import ProgressBar from 'primevue/progressbar';

const { tenant } = useSharedData();

withDefaults(
  defineProps<{
    password: string;
    isLoading?: boolean;
    disabled?: boolean;
    passwordError?: string;
  }>(),
  {
    loading: false,
    disabled: false,
    passwordError: undefined,
  }
);

defineEmits<{
  (e: 'submit-clicked'): void;
  (e: 'update:password', password: string): void;
}>();
</script>

<template>
  <div class="flex min-h-full">
    <div class="flex min-w-full flex-col justify-center px-0 py-12">
      <div class="w-full sm:mx-auto sm:min-w-96 sm:max-w-md">
        <div class="relative overflow-hidden bg-white px-6 py-12 shadow sm:rounded-lg">
          <div v-if="isLoading" class="absolute left-0 top-0 h-2 w-full rounded-2xl">
            <ProgressBar mode="indeterminate" style="height: 2px"></ProgressBar>
          </div>
          <div class="mb-12 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="mx-auto h-full w-52">
              <Logo :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'" />
            </div>
          </div>

          <form class="space-y-4">
            <div class="sm:col-span-3">
              <label for="password" class="block select-none text-sm font-medium leading-6 text-gray-900"
                >Please confirm your password before continuing</label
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
                  auto-complete="current-password"
                  input-class="w-full"
                />

                <small class="p-error" id="password-error">{{ passwordError || '&nbsp;' }}</small>
              </div>
            </div>
            <div class="grid text-xs">
              <Button type="submit" label="Confirm" :disabled="disabled" @click.prevent="$emit('submit-clicked')" />
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
