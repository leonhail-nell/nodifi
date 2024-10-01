<script setup lang="ts">
import { ArrowTopRightOnSquareIcon } from '@heroicons/vue/24/outline';
</script>

<template>
  <div class="flex w-full shrink-0 items-center bg-white p-4">
    <div class="flex gap-x-1 text-sm text-gray-400">
      <p>Your security and privacy data is our priority.</p>
      <a class="flex items-center gap-x-1 underline" href="/report-incident" target="_blank">
        <span>Report a concern</span>
        <ArrowTopRightOnSquareIcon class="h-4 w-4" aria-hidden="true" />
      </a>
      <a class="flex items-center gap-x-1 underline" href="/data-request" target="_blank">
        <span>Request your data</span>
        <ArrowTopRightOnSquareIcon class="h-4 w-4" aria-hidden="true" />
      </a>
    </div>
    <div style="margin-left: auto" class="text-sm text-gray-400">
      <a href="mailto:info@assetfinanceexchange.com.au" target="_blank">info@assetfinanceexchange.com.au</a>
    </div>
  </div>
</template>
