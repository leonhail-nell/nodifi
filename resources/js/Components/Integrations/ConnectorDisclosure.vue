<script setup lang="ts">
import { Logo } from '@/Components';
import useSharedData from '@/Composables/useSharedData';
import { fromConnectorSlug, fromLenderSlug } from '@/Services/logo';
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import { CheckIcon } from '@heroicons/vue/20/solid';
import { ChevronDownIcon } from '@heroicons/vue/24/outline';
import Button from 'primevue/button';
import Chip from 'primevue/chip';
import type { DynamicDialogCloseOptions } from 'primevue/dynamicdialogoptions';
import { useDialog } from 'primevue/usedialog';
import { v4 as uuidv4 } from 'uuid';
import type { VNode } from 'vue';
import { computed, h, ref, watch } from 'vue';
import CredentialsInputModal from './CredentialsInputModal.vue';
import CredentialsModalHeader from './CredentialsModalHeader.vue';
import emailExamples from './emailExamples.json';

const dialog = useDialog();

const { user } = useSharedData();

const props = defineProps<{
  connectorType: App.Data.Integrations.ConnectorType;
  activeConnectors: string[];
  userConnectors: App.Data.Integrations.Connector[];
  showApplicationType: boolean;
  isLender: boolean;
  openDisclosure: string;
}>();

const emits = defineEmits<{
  (e: 'clicked', id: string): void;
  (e: 'close-disclosure', id: string): void;
}>();

function openModal(
  connectorType: App.Data.Integrations.ConnectorType,
  editable: boolean,
  connector?: App.Data.Integrations.Connector[]
) {
  dialog.open(CredentialsInputModal, {
    data: {
      fields: connectorType.fields,
      connectorType,
      userId: user.id,
      editable,
      connector,
    },
    templates: {
      header: h(CredentialsModalHeader, {
        logo: !props.isLender
          ? fromConnectorSlug(connectorType.slug ?? 'nodifi')
          : fromLenderSlug(connectorType.lenderSlug ?? 'nodifi'),
        applicationType: connectorType.lenderSlug === 'plenti' ? getLoanType(connectorType.slug) : undefined,
      }),
    },
    props: {
      header: editable ? 'Replace Credentials' : 'Add Credentials',
      style: {
        width: '40vw',
      },
      breakpoints: {
        '960px': '75vw',
        '640px': '90vw',
      },
      modal: true,
      draggable: false,
      closable: false,
    },
    onClose: (options: DynamicDialogCloseOptions) => {
      if (options.data?.success) {
        emits('close-disclosure', disclosureId.value);
      }
    },
  });
}

function getLoanType(slug: string) {
  switch (slug) {
    case 'connector-submission-plenti-secured':
      return 'Consumer Secured';
    case 'connector-submission-plenti-unsecured':
      return 'Consumer Unsecured';
    default:
      throw new Error('No mapping exists for this slug');
  }
}

const disclosureId = ref(uuidv4());
const disclosure = ref<VNode<HTMLButtonElement> | null>(null);

function onClick() {
  if (disclosure.value?.el?.getAttribute('aria-expanded') === 'false') {
    emits('clicked', disclosureId.value);
  }
}

watch(
  () => props.openDisclosure,
  () => {
    if (
      disclosure.value &&
      disclosureId.value !== props.openDisclosure &&
      disclosure.value.el?.getAttribute('aria-expanded') !== 'false'
    ) {
      disclosure.value.el?.click();
    }
  }
);

const emailExampleHTML = computed(() => {
  return emailExamples.find((e) => e.slug === props.connectorType.slug)?.details;
});
</script>

<template>
  <Disclosure v-slot="{ open }">
    <DisclosureButton class="col-span-3 grid grid-cols-3 gap-x-4" @click="onClick" ref="disclosure">
      <div class="ml-8 max-h-28 min-h-20 w-44 px-2 py-4">
        <Logo
          :logo="
            !isLender
              ? fromConnectorSlug(connectorType.slug ?? 'nodifi')
              : fromLenderSlug(connectorType.lenderSlug ?? 'nodifi')
          "
        ></Logo>
        <div
          v-if="connectorType.lenderSlug === 'plenti'"
          class="mt-3 rounded-md bg-gray-100 py-1 text-sm text-gray-400"
        >
          {{ getLoanType(connectorType.slug) }}
        </div>
      </div>
      <div class="col-span-2 flex h-full flex-row-reverse items-center">
        <component
          :is="ChevronDownIcon"
          class="mr-8 h-7 w-7 cursor-pointer text-gray-600 transition-all"
          :class="[open ? '-rotate-180' : '']"
        />
        <div class="mr-8">
          <Chip
            :label="activeConnectors.includes(connectorType.slug) ? 'Active' : 'Disabled'"
            class="min-w-28 justify-center !px-4"
            :class="[
              activeConnectors.includes(connectorType.slug)
                ? '!bg-green-100 !text-green-600'
                : '!bg-red-100 !text-red-600',
            ]"
          ></Chip>
        </div>
      </div>
    </DisclosureButton>
    <transition
      enter-active-class="transition-all duration-300 max-h-0 overflow-hidden"
      enter-to-class="max-h-[450px]"
      leave-active-class="transition-all duration-300 overflow-hidden"
      leave-from-class="max-h-[450px]"
      leave-to-class="max-h-0"
    >
      <DisclosurePanel class="col-span-3">
        <div class="col-span-3 flex flex-col space-y-6 rounded-md border bg-white p-8">
          <div
            class="flex h-full items-center justify-between"
            :class="[!showApplicationType ? 'flex-row-reverse' : 'flex-row']"
          >
            <div v-if="showApplicationType">
              <div class="col-span-3 flex flex-wrap gap-x-2 gap-y-1">
                <Chip
                  v-for="feature in connectorType.features"
                  :key="feature"
                  :label="feature"
                  class="!bg-secondary-100 !px-4 !text-secondary-500"
                >
                  <template #icon>
                    <component :is="CheckIcon" class="inline h-5 w-5" />
                  </template>
                </Chip>
              </div>
            </div>
            <Button
              @click="
                openModal(
                  connectorType,
                  activeConnectors.includes(connectorType.slug),
                  props.userConnectors.filter((userConnector) => userConnector.type.id === connectorType.id)
                )
              "
              class="w-42"
              severity="primary"
              :label="activeConnectors.includes(connectorType.slug) ? 'Edit Credentials' : 'Add Credentials'"
            />
          </div>
          <div class="col-span-3" v-if="emailExampleHTML">
            <div class="flex w-full justify-between rounded-t-md bg-gray-100 px-4 py-2 text-gray-600">
              <h4 class="font-bold">Want to know how you can obtain credentials?</h4>
            </div>
            <div v-html="emailExampleHTML" class="border border-gray-100 p-4"></div>
          </div>
        </div>
      </DisclosurePanel>
    </transition>
  </Disclosure>
</template>
