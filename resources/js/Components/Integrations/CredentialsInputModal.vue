<script setup lang="ts">
import { injectStrict } from '@/Services/util';
import { useForm } from '@inertiajs/vue3';
import type { Method } from 'axios';
import { camelCase, capitalize, lowerCase } from 'lodash';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import type { DynamicDialogOptions } from 'primevue/dynamicdialogoptions';
import InputText from 'primevue/inputtext';
import Message from 'primevue/message';
import { useConfirm } from 'primevue/useconfirm';
import { computed, ref } from 'vue';

const dialogRef = injectStrict<DynamicDialogOptions>('dialogRef');
const fields: string[] = dialogRef.value.data.fields;
const connectorType: App.Data.Integrations.ConnectorType = dialogRef.value.data.connectorType;
const userId: number = dialogRef.value.data.userId;
const formFields = fields.reduce((prev, curr) => ({ ...prev, [curr]: null }), {});
const fieldRefs = ref<{ [key: string]: string }>(formFields);
const [connector]: App.Data.Integrations.Connector[] = dialogRef.value.data.connector;

const isEditable = computed(() => !!connector);

const confirm = useConfirm();

const form = useForm<{ 'connector-type': string; settings: object; users: number[] } & Record<string, unknown>>({
  'connector-type': connectorType.slug,
  settings: {},
  users: [userId],
});

const aggregatorOptions = ref([
  { label: 'Nodifi', value: 'nodifi' },
  { label: 'LMG', value: 'lmg' },
  { label: 'Fast', value: 'fast' },
  { label: 'Plan', value: 'plan' },
  { label: 'Choice', value: 'choice' },
  { label: 'Loan Market', value: 'loanmarket' },
]);

function onClick(method: Method) {
  if (method === 'post') {
    createCredentials();
  }
  if (method === 'put') {
    updateCredentials();
  }
  if (method === 'delete') {
    deleteCredentials();
  }
}

function createCredentials() {
  form
    .transform((data) => ({
      ...data,
      settings: { ...fieldRefs.value },
    }))
    .submit('post', route('inertia.settings.integrations.store'), {
      preserveScroll: true,
      onFinish: () => {
        if (!form.hasErrors) {
          dialogRef.value.close({ success: true });
        }
      },
    });
}

function updateCredentials() {
  form
    .transform((data) => ({
      ...data,
      settings: { ...fieldRefs.value },
    }))
    .submit('put', route('inertia.settings.integrations.update', connector?.id), {
      preserveScroll: true,
      onFinish: () => {
        if (!form.hasErrors) {
          dialogRef.value.close({ success: true });
        }
      },
    });
}

function deleteCredentials() {
  (() => {
    confirm.require({
      header: 'Confirm Delete',
      message: 'Are you sure you want to delete your lender credentials?',
      accept: () => {
        form.submit('delete', route('inertia.settings.integrations.destroy', connector?.id), {
          preserveScroll: true,
          onFinish: () => {
            if (!form.hasErrors) {
              dialogRef.value.close({ success: true });
            }
          },
        });
      },
      acceptLabel: 'Delete Credentials',
      rejectLabel: 'Cancel',
    });
  })();
}
</script>

<template>
  <div class="flex flex-col space-y-2">
    <Message v-if="isEditable" severity="warn" :closable="false">
      <div class="ml-2 flex flex-col">
        <div>You currently have credentials saved for this lender</div>
        <div>Your existing credentials will be overwritten</div>
      </div>
    </Message>
    <div v-for="field in fields" :key="field">
      <label :for="field" class="block select-none text-base font-medium leading-6 text-gray-900">{{
        capitalize(lowerCase(field))
      }}</label>
      <div class="mt-2 grid grid-cols-4">
        <div class="col-span-3">
          <Dropdown
            class="w-full"
            v-model="fieldRefs[field]"
            :options="aggregatorOptions"
            option-value="value"
            option-label="label"
            v-if="field === 'aggregator'"
          />
          <InputText class="w-full" v-model="fieldRefs[field]" v-else />
          <small class="p-error" :id="`inputError${camelCase(field)}`">{{ form.errors[field] || '&nbsp;' }}</small>
        </div>
      </div>
    </div>
    <small class="p-error" id="inputErrorSettings">{{ form.errors.settings || '&nbsp;' }}</small>
  </div>
  <div class="flex w-full space-x-4 pt-4">
    <Button v-if="isEditable" label="Delete" severity="danger" text @click="onClick('delete')" />
    <Button
      :class="[isEditable && '!ml-auto']"
      label="Cancel"
      severity="secondary"
      outlined
      @click="dialogRef.close()"
    />
    <Button
      :class="[isEditable ? '' : '!ml-auto']"
      :label="isEditable ? 'Replace Credentials' : 'Add Credentials'"
      @click="onClick(isEditable ? 'put' : 'post')"
    />
  </div>
</template>
