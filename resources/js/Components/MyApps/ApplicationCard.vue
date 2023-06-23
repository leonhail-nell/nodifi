<script setup lang="ts">
import { Logo } from '@/Components';
import { DropdownMenu } from '@/Components/Common';
import { fromAssister, isLogo } from '@/Services/logo';
import { ArrowRightIcon } from '@heroicons/vue/24/solid';
import Chip from 'primevue/chip';

defineProps<{
  application: App.Data.Applications.ApplicationData;
}>();
</script>

<template>
  <div class="rounded-md border-l-8 border-primary-400 bg-white p-4 shadow-md">
    <div class="pb-4">
      <div class="flex justify-between">
        <div>
          <div class="font-bold">{{ application.name }}</div>
          <div class="-mb-1 text-xs font-bold">{{ application.referralType }}</div>
        </div>
        <div>
          <DropdownMenu
            :items="[
              {
                label: 'Withdraw',
              },
              {
                label: 'Archive',
              },
            ]"
          />
        </div>
      </div>
    </div>
    <div class="pb-4">
      <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center">
          <div v-if="application.activeAssisterSubmission?.number" class="text-xs font-bold">
            {{ application.activeAssisterSubmission.number }}
          </div>
        </div>
        <Chip>
          <div class="truncate text-xs font-bold">{{ application.type }}</div>
        </Chip>
      </div>

      <div class="flex items-center justify-between">
        <div></div>
        <Chip>
          <div class="truncate text-xs font-bold">{{ application.stage }}</div>
        </Chip>
      </div>
    </div>
    <div>
      <div class="flex items-center">
        <Logo
          v-if="application.activeAssisterSubmission"
          class="h-6"
          :logo="fromAssister(application.activeAssisterSubmission.assister)"
        />
        <ArrowRightIcon
          v-if="application.activeAssisterSubmission && application.activeLenderSubmission"
          class="mx-4 h-4 w-4"
        />
        <div v-if="application.activeLenderSubmission" class="flex h-6 w-16 items-center">
          <Logo
            v-if="application.activeLenderSubmission"
            :logo="
              isLogo(application.activeLenderSubmission.lender.slug)
                ? application.activeLenderSubmission.lender.slug
                : 'nodifi'
            "
          />
        </div>
      </div>
    </div>
  </div>
</template>
