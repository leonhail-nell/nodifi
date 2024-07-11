<script setup lang="ts">
import { Logo } from '@/Components';
import { Logo as AfxLogo } from '@/Components/Afx';
import { useSharedData } from '@/Composables';
import { CopyStatus } from '@/Constants';
import { PlainLayout } from '@/Layouts';
import { isLogo } from '@/Services/logo';
import { DocumentDuplicateIcon } from '@heroicons/vue/24/outline';
import { Head, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import InputText from 'primevue/inputtext';
import ProgressBar from 'primevue/progressbar';
import { ref } from 'vue';

defineOptions({
  layout: PlainLayout,
});

const props = defineProps<{
  qrCode: string;
  recoveryCodes: string[];
}>();

const { tenant, afx } = useSharedData();

const copyText = ref(CopyStatus.Copy as string);

const form = useForm({
  codesSaved: false,
  code: '',
});

const buttonStyles = afx
  ? {
      root: {
        class: '!bg-afx-button !text-afx-primary hover:!bg-afx-primary hover:!text-black !border-none',
      },
      label: { class: '!text-sm !font-medium' },
    }
  : {};

const onConfirm = () => {
  form.post('/two-factor-confirm');
};

async function onCopyCodes() {
  await navigator.clipboard.writeText(props.recoveryCodes.join('\n'));
  copyText.value = CopyStatus.Copied;
}
</script>

<template>
  <Head title="Two Factor Setup" />

  <div class="flex min-h-full items-center justify-center py-8">
    <div class="w-full sm:mx-auto sm:min-w-96 sm:max-w-xl">
      <div class="relative overflow-hidden bg-white px-6 py-12 shadow sm:rounded-lg">
        <div v-if="form.processing" class="absolute left-0 top-0 h-2 w-full rounded-2xl">
          <ProgressBar mode="indeterminate" style="height: 2px"></ProgressBar>
        </div>
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
          <div class="mx-auto mb-8 h-full w-52">
            <AfxLogo
              v-if="afx"
              :logo="isLogo('asset-finance-exchange-dark') ? 'asset-finance-exchange-dark' : 'nodifi'"
            />
            <Logo v-else :logo="isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi'" />
          </div>
        </div>

        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-x-0 gap-y-0 px-4 sm:px-6 md:grid-cols-1 lg:px-8">
          <div class="col-span-2 border-gray-100">
            <p class="text-sm font-light leading-6 text-gray-900">
              Please set up two factor authentication to continue.
            </p>
          </div>
          <div>
            <h2 class="mb-2 mt-8 text-base font-semibold leading-7">Scan QR Code</h2>
          </div>
          <div class="col-span-2 border-gray-100">
            <p class="text-sm font-light leading-6 text-gray-900">Scan this QR code with your authentication app</p>

            <dd v-html="qrCode" class="mt-4"></dd>
          </div>
          <div>
            <h2 class="mb-2 mt-8 text-base font-semibold leading-7">Recovery Codes</h2>
          </div>
          <div class="col-span-2 border-gray-100">
            <dt class="text-grey-900 text-sm font-light leading-6">
              <b>These codes will only appear once.</b> If you loose access and don't have access to your authentication
              app these codes will be the only way to recover your account.
            </dt>
            <div class="mt-4 grid w-full max-w-md grid-cols-2 gap-2 rounded-md bg-gray-100 p-4">
              <dd v-for="code in recoveryCodes" :key="code" class="text-sm leading-6 text-gray-700">
                {{ code }}
              </dd>
            </div>
            <div class="mt-2">
              <Button :pt="buttonStyles" size="small" @click="onCopyCodes">
                <component :is="DocumentDuplicateIcon" class="h-5 w-5"></component>
                <p class="ml-1 text-sm font-light leading-6">{{ copyText }}</p>
              </Button>
            </div>

            <div>
              <h2 class="mb-2 mt-8 text-base font-semibold leading-7">Confirm Authentication Code</h2>
            </div>
            <div class="col-span-2 border-gray-100">
              <dt class="text-sm font-light leading-6 text-gray-900">
                Confirm your two factor authentication code to enable
              </dt>
              <div class="flex w-full flex-col">
                <InputText
                  id="code"
                  v-model="form.code"
                  placeholder="Authentication Code"
                  :class="{
                    'p-invalid': form.errors.code,
                  }"
                  :feedback="false"
                />
                <small class="p-error" id="two-factor-error">{{ form.errors.code || '&nbsp;' }}</small>
              </div>

              <div class="mb-4 flex flex-row items-center">
                <Checkbox v-model="form.codesSaved" id="codesSaved" :binary="true" />
                <label for="codesSaved" class="ml-2 block text-sm font-light leading-6 text-gray-900"
                  >I have saved the recovery codes in a safe place</label
                >
              </div>
              <Button :pt="buttonStyles" type="submit" :disabled="!form.codesSaved || !form.code" @click="onConfirm"
                >Confirm</Button
              >
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
