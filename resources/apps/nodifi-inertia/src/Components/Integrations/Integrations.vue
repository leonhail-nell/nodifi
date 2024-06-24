<script setup lang="ts">
import { ConnectorDisclosure } from '@/Components';
import Message from 'primevue/message';
import { computed, ref } from 'vue';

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
  <div class="mx-auto grid w-full grid-cols-1 gap-y-6 md:grid-cols-3">
    <div class="col-span-3">
      <Message severity="info" :closable="false">
        <div class="ml-2 flex flex-col">
          <div>Integrations require an accreditation / agreement with the lender supplier</div>
          <div>Please speak to your Nodifi representative to discuss how to obtain accreditation</div>
        </div>
      </Message>
    </div>

    <div class="col-span-3 w-full border-t border-gray-100">
      <dl class="divide-y divide-gray-100">
        <div class="gap-4 p-2 px-0 sm:grid sm:grid-cols-3">
          <h1 class="col-span-3 mx-4">Lender</h1>
        </div>
        <div v-for="connectorType in lenderConnectorTypes" :key="connectorType.id" class="grid grid-cols-3 p-4 px-0">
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
        <div v-for="connectorType in nonLenderConnectorTypes" :key="connectorType.id" class="grid grid-cols-3 p-4 px-0">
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
</template>
