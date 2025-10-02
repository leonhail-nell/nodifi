<script setup lang="ts">
  import { Logo } from '@/Components';
  import { useSharedData } from '@/Composables';
  import { isLogo } from '@/Services/logo';
  import Button from 'primevue/button';
  import InputText from 'primevue/inputtext';
  import ProgressBar from 'primevue/progressbar';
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
    (e: 'update:code', code?: string): void;
    (e: 'update:recoveryCode', recovery_code?: string): void;
  }>();

  const { tenant } = useSharedData();

  const authenticateWithKey = ref(false);

  const authenticateSwitchLabel = computed(() =>
    authenticateWithKey.value ? 'Try with authenticator app' : 'Try with recovery code'
  );

  function onUpdate(event?: string) {
    if (authenticateWithKey.value) {
      emits('update:recoveryCode', event);
    } else {
      emits('update:code', event);
    }
  }
</script>

<template>
  <div class="flex min-h-full">
    <div class="flex min-w-full flex-col justify-center px-0 py-12">
      <div class="w-full sm:mx-auto sm:min-w-96 sm:max-w-md">
        <div class="relative overflow-hidden border border-gray-200 px-6 py-12 sm:rounded-lg">
          <div
            v-if="isLoading"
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

          <form class="space-y-2">
            <div class="sm:col-span-3">
              <label
                v-if="authenticateWithKey"
                for="recoveryCode"
                class="block select-none text-sm font-medium leading-6 text-gray-900"
                >Authenticate using one of your saved recovery codes</label
              >

              <label
                v-else
                for="code"
                class="block select-none text-sm font-medium leading-6 text-gray-900"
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

                <small
                  class="c-error"
                  id="code-error"
                  >{{ codeError || recoveryCodeError || '&nbsp;' }}</small
                >
              </div>
            </div>
            <div class="grid text-xs">
              <Button
                type="submit"
                label="Confirm"
                :disabled="disabled"
                @click.prevent="$emit('submit-clicked')"
              />
            </div>
            <div class="flex w-full justify-center">
              <Button
                link
                class="p-button-sm"
                :label="authenticateSwitchLabel"
                @click="authenticateWithKey = !authenticateWithKey"
              />
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>
