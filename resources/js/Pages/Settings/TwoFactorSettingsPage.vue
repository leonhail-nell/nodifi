<script setup lang="ts">
import { Card, Tabs } from '@/Components/Common';
import { Title } from '@/Components/Common/Page';
import { CopyStatus, TwoFactorPages } from '@/Constants';
import { DocumentDuplicateIcon } from '@heroicons/vue/24/outline';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Checkbox from 'primevue/checkbox';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';

const props = defineProps<{
  qrCode: string;
  recoveryCodes: string[];
}>();

const tabs = ref([
  {
    label: TwoFactorPages.TwoFactorAuthentication,
    route: route('inertia.settings.user.two-factor-authentication.index'),
  },
]);

const copyText = ref(CopyStatus.Copy as string);

const form = useForm({
  codesSaved: false,
  code: '',
});

function onConfirm() {
  return form.post(route('inertia.settings.user.two-factor-authentication.store'));
}

async function onCopyCodes() {
  await navigator.clipboard.writeText(props.recoveryCodes.join('\n'));
  copyText.value = CopyStatus.Copied;
}
</script>

<template>
  <div>
    <Head title="Setup 2FA" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <Title page="Settings" sub-page="User" />

      <Card class="col-span-12">
        <Tabs :tabs="tabs" :selected="TwoFactorPages.TwoFactorAuthentication" />

        <div class="divide-y divide-white/5">
          <div class="mx-auto grid max-w-6xl grid-cols-1 gap-x-8 gap-y-10 px-4 py-16 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7">Scan QR Code</h2>
            </div>
            <div class="col-span-2 border-t border-gray-100">
              <p class="text-sm font-light leading-6 text-gray-900">Scan this QR code with your authentication app</p>

              <dd v-html="qrCode" class="mt-4"></dd>
            </div>
            <div>
              <h2 class="text-base font-semibold leading-7">Recovery Codes</h2>
            </div>
            <div class="col-span-2 border-t border-gray-100">
              <dt class="text-grey-900 text-sm font-light leading-6">
                <b>These codes will only appear once.</b> If you loose access and don't have access to your
                authentication app these codes will be the only way to recover your account.
              </dt>
              <div class="mt-4 grid w-full max-w-md grid-cols-2 gap-2 rounded-md bg-gray-100 p-4">
                <dd v-for="code in recoveryCodes" :key="code" class="text-sm leading-6 text-gray-700">
                  {{ code }}
                </dd>
              </div>
              <div class="mt-1">
                <Button size="small" @click="onCopyCodes">
                  <component :is="DocumentDuplicateIcon" class="h-5 w-5"></component>
                  <p class="ml-1 text-sm font-light leading-6">{{ copyText }}</p>
                </Button>
              </div>
            </div>
            <div>
              <h2 class="text-base font-semibold leading-7">Confirm Authentication Code</h2>
            </div>
            <div class="col-span-2 border-t border-gray-100">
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
                <Checkbox v-model="form.codesSaved" id="codeSaved" :binary="true" />
                <label for="codesSaved" class="ml-2 block text-sm font-light leading-6 text-gray-900"
                  >I have saved the recovery codes in a safe place</label
                >
              </div>
              <Button type="submit" :disabled="!form.codesSaved || !form.code" @click="onConfirm">Confirm</Button>
            </div>
          </div>
        </div>
      </Card>
    </div>
  </div>
</template>
