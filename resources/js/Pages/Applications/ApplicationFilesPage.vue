<script setup lang="ts">
import logo from '@/../img/logos/nodifi.png';
import { Title } from '@/Components';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationListData;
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
  <Head title="Application Files" />

  <Title page="My App" :sub-page="application.name" />

  <div
    v-if="boxReady"
    :id="`boxFolder${props.application.guid}`"
    class="flex h-full w-full grow items-stretch overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm"
  ></div>
  <div v-else>
    <p class="mb-2">Your application file folders are still being set up. Please refresh the page in a few minutes.</p>
    <p>If this message persists, please contact support.</p>
  </div>
</template>
