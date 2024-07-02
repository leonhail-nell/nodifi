<script setup lang="ts">
import { Logo, Sidebar } from '@/Components/Afx';
import Button from 'primevue/button';
import Password from 'primevue/password';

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
  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col items-center justify-center overflow-auto">
      <div class="w-full max-w-[552px]">
        <div class="mb-4 w-52">
          <Logo logo="asset-finance-exchange-dark" />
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
          <div class="flex w-full flex-row justify-between">
            <Button
              type="submit"
              label="Confirm"
              :disabled="disabled"
              @click.prevent="$emit('submit-clicked')"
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
  </div>
</template>
