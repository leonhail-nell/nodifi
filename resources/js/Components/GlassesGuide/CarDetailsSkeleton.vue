<script setup lang="ts">
import Skeleton from 'primevue/skeleton';
</script>

<template>
  <div class="max-w-xl rounded-md bg-white p-6 shadow-md">
    <div class="mb-4 w-full self-center justify-self-center">
      <Skeleton class="!h-full !min-h-96 !w-full" />
    </div>
    <div>
      <div>
        <div class="mb-4 flex w-full flex-col md:flex-row">
          <div class="flex space-x-2">
            <Skeleton class="!h-full !w-32" />
            <Skeleton class="!h-full !w-32" />
          </div>
          <div class="ml-auto w-60 self-center">
            <Skeleton class="!h-16 !w-full" />
          </div>
        </div>
        <Skeleton class="!h-52 !w-full" />
      </div>
    </div>
  </div>
</template>
