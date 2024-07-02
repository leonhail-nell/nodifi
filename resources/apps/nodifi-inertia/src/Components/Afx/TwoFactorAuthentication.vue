<script setup lang="ts">
import { Logo, Sidebar } from '@/Components/Afx';
import Button from 'primevue/button';
import InputText from 'primevue/inputtext';
import { computed, ref } from 'vue';

withDefaults(
  defineProps<{
    code: string;
    recoveryCode?: string;
    isLoading?: boolean;
    disabled?: boolean;
    codeError?: string;
    recoveryCodeError?: string;
  }>(),
  {
    loading: false,
    disabled: false,
    codeError: undefined,
    recoveryCode: '',
    recoveryCodeError: undefined,
  }
);

const emits = defineEmits<{
  (e: 'submit-clicked'): void;
  (e: 'update:code', code: string): void;
  (e: 'update:recoveryCode', recovery_code: string): void;
}>();

const authenticateWithKey = ref(false);

const authenticateSwitchLabel = computed(() =>
  authenticateWithKey.value ? 'Use authenticator app' : 'Use recovery code'
);

function onUpdate(event: string) {
  if (authenticateWithKey.value) {
    emits('update:recoveryCode', event);
  } else {
    emits('update:code', event);
  }
}
</script>

<template>
  <div class="flex h-full overflow-hidden">
    <Sidebar :show-navigation="false" :open="true" />

    <div class="relative flex h-full grow flex-col items-center justify-center overflow-auto">
      <div class="w-full max-w-[552px]">
        <div class="mb-4 w-52">
          <Logo logo="asset-finance-exchange-dark" />
        </div>

        <form class="space-y-2">
          <div class="sm:col-span-3">
            <label
              v-if="authenticateWithKey"
              for="recoveryCode"
              class="block select-none text-sm font-medium leading-6 text-gray-900"
              >Authenticate using one of your saved recovery codes</label
            >

            <label v-else for="code" class="block select-none text-sm font-medium leading-6 text-gray-900"
              >Enter the code from your authenticator app</label
            >
            <div class="mt-2">
              <InputText
                toggle-mask
                class="w-full"
                :id="!authenticateWithKey ? 'code' : 'recoveryCode'"
                :model-value="!authenticateWithKey ? code : recoveryCode"
                :class="{
                  'p-invalid': !authenticateWithKey ? codeError : recoveryCodeError,
                }"
                :disabled="disabled"
                :feedback="false"
                :placeholder="authenticateWithKey ? 'Recovery Code' : 'Authenticator Code'"
                @update:model-value="onUpdate($event)"
              />

              <small class="c-error" id="code-error">{{ codeError || recoveryCodeError || '&nbsp;' }}</small>
            </div>
          </div>
          <div class="flex w-full flex-row justify-between">
            <div class="flex flex-col items-start justify-start">
              <p class="leading-1 text-xs font-light">Can't access your code?</p>
              <Button
                link
                class="p-button-xs"
                :label="authenticateSwitchLabel"
                @click="authenticateWithKey = !authenticateWithKey"
                :pt="{
                  root: {
                    class: '!p-0 !m-0',
                  },
                  label: { class: '!text-xs !font-light' },
                }"
              />
            </div>
            <Button
              type="submit"
              label="Verify Code"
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
