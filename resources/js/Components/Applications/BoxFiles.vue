<script setup lang="ts">
import logo from '@/../img/logos/nodifi.png';
import { onMounted } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData;
  boxReady: boolean;
  boxFolder: string;
  boxToken: string;
}>();

onMounted(() => {
  if (!props.boxReady) {
    return;
  }

  const contentExplorer = new window.Box.ContentExplorer();

  contentExplorer.show(props.boxFolder, props.boxToken, {
    logoUrl: logo,
    container: `#boxFolder${props.application.guid}`,
    canDownload: true,
    canDelete: false,
    canRename: false,
    canUpload: true,
    canShare: false,
    canSetShareAccess: false,
  });
});
</script>
<template>
  <div
    v-if="boxReady"
    :id="`boxFolder${props.application.guid}`"
    class="boxFolder-component flex h-full w-full grow items-stretch overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm"
  ></div>
  <div v-else>
    <p class="mb-2">Your application file folders are still being set up. Please refresh the page in a few minutes.</p>
    <p>If this message persists, please contact support.</p>
  </div>
</template>

<style lang="scss">
.boxFolder-component {
  .btn.btn-primary {
    color: #fff;
    background-color: #0061d5;
    border-color: #0061d5;
  }
}
</style>
