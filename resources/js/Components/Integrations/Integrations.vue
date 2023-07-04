<script setup lang="ts">
import { SettingsTabs } from '@/Components/Common';
import Message from 'primevue/message';
import { computed, ref } from 'vue';
import ConnectorDisclosure from './ConnectorDisclosure.vue';

const props = defineProps<{
  connectorTypes: App.Data.Integrations.ConnectorType[];
  userConnectors: App.Data.Integrations.Connector[];
}>();

const activeConnectors = computed(() => props.userConnectors.map((connector) => connector.type.slug));

const lenderConnectorTypes = computed(() =>
  props.connectorTypes.filter((connectorType) => connectorType.lenderSlug !== null)
);

const nonLenderConnectorTypes = computed(() =>
  props.connectorTypes.filter((connectorType) => connectorType.lenderSlug === null)
);

const openDisclosure = ref('');

function onClick(id: string) {
  openDisclosure.value = id;
}

function closeDisclosure(id: string) {
  if (openDisclosure.value === id) {
    openDisclosure.value = '';
  }
}
</script>

<template>
  <div>
    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <div class="col-span-12">
        <div class="text-xl font-bold uppercase tracking-widest text-primary-400">Settings</div>
        <div class="text-4xl font-bold text-gray-800">Integrations</div>
      </div>

      <div class="col-span-12 rounded-md bg-white p-6 drop-shadow-md">
        <SettingsTabs selected="Integrations" />

        <div class="divide-y divide-white/5">
          <div class="mx-auto grid max-w-5xl grid-cols-1 gap-x-6 gap-y-10 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="col-span-3">
              <Message severity="info" :closable="false">
                <div class="ml-2 flex flex-col">
                  <div>Integrations require an accreditation / agreement with the lender supplier</div>
                  <div>Please speak to your Nodifi representative to discuss how to obtain accreditation</div>
                </div>
              </Message>
            </div>

            <div class="col-span-3 border-t border-gray-100">
              <dl class="divide-y divide-gray-100">
                <div class="gap-4 p-2 px-0 sm:grid sm:grid-cols-3">
                  <h1 class="col-span-3 mx-4">Lender</h1>
                </div>
                <div
                  v-for="connectorType in lenderConnectorTypes"
                  :key="connectorType.id"
                  class="grid grid-cols-3 p-4 px-0"
                >
                  <ConnectorDisclosure
                    :connector-type="connectorType"
                    :active-connectors="activeConnectors"
                    :user-connectors="userConnectors"
                    show-application-type
                    is-lender
                    @clicked="onClick"
                    @close-disclosure="closeDisclosure"
                    :open-disclosure="openDisclosure"
                  />
                </div>
              </dl>
            </div>

            <div class="col-span-3 border-t border-gray-100">
              <dl class="divide-y divide-gray-100">
                <div class="gap-4 p-2 px-0 sm:grid sm:grid-cols-3">
                  <h1 class="col-span-3 mx-4">Other</h1>
                </div>
                <div
                  v-for="connectorType in nonLenderConnectorTypes"
                  :key="connectorType.id"
                  class="grid grid-cols-3 p-4 px-0"
                >
                  <ConnectorDisclosure
                    :connector-type="connectorType"
                    :active-connectors="activeConnectors"
                    :user-connectors="userConnectors"
                    :show-application-type="false"
                    :is-lender="false"
                    @clicked="onClick"
                    @close-disclosure="closeDisclosure"
                    :open-disclosure="openDisclosure"
                  />
                </div>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
