<script setup lang="ts">
import { DropdownMenu, Logo } from '@/Components';
import { isLogo } from '@/Services/logo';
import { InformationCircleIcon } from '@heroicons/vue/24/outline';
import { ArrowRightIcon } from '@heroicons/vue/24/solid';
import { router } from '@inertiajs/core';
import { route } from 'momentum-trail';
import Avatar from 'primevue/avatar';
import Chip from 'primevue/chip';
import { computed } from 'vue';

const props = defineProps<{
  application: App.Data.Applications.ApplicationData;
}>();

const indicatorClass = computed(() => {
  if (props.application.target === 'Assister') {
    if (props.application.edited) {
      return 'border-l-8 border-yellow-300';
    }
    return 'border-l-8 border-primary-400';
  }
  return '';
});

const applicationOwnerInitials = computed(() => {
  const initials = props.application.ownerFirstname.charAt(0) + props.application.ownerLastname.charAt(0);
  return initials === '' ? props.application.user.charAt(0).toUpperCase() : initials;
});
</script>

<template>
  <div
    class="flex max-h-56 min-h-56 flex-col justify-between rounded-md bg-white p-4 shadow-md"
    :class="[indicatorClass]"
  >
    <div class="pb-4">
      <div class="flex justify-between">
        <div class="basis-4/5">
          <div class="max-w-3/5 line-clamp-2 font-bold text-gray-700">
            {{ application.name }}
          </div>
          <div class="-mb-1 text-xs font-light text-gray-500">{{ application.referralType }}</div>
        </div>
        <div class="basis-18 grid grid-cols-2 place-content-center gap-2 self-start">
          <Avatar
            :label="applicationOwnerInitials"
            class="!bg-primary-400 !text-sm text-white"
            size="normal"
            shape="circle"
          />
          <DropdownMenu
            :items="[
              {
                label: 'View',
                command: () => {
                  router.visit(route('inertia.applications.people', { application: application.guid }));
                },
              },
              {
                label: 'Withdraw',
              },
              {
                label: 'Archive',
              },
            ]"
          />
          <Avatar
            v-if="props.application.target === 'Assister' && props.application.edited"
            class="col-start-2 !bg-yellow-300"
            size="normal"
            shape="circle"
            v-tooltip="{
              value: `<div class='text-white'>This application has changes since it was last submitted.<br>To clear this warning, please submit the application.</div>`,
              escape: true,
              class: '!min-w-fit',
            }"
            ><div class="flex items-center justify-center">
              <component :is="InformationCircleIcon" class="h-7 w-7 text-black"></component></div
          ></Avatar>
        </div>
      </div>
    </div>
    <div class="pb-4">
      <div class="mb-4 flex items-center justify-between">
        <div class="flex items-center">
          <div v-if="application.activeAssisterSubmission?.number" class="text-sm text-gray-700">
            {{ application.activeAssisterSubmission.number }}
          </div>
        </div>
      </div>
    </div>
    <div>
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-x-2">
          <img
            v-if="application.target === 'Lender' || application.target === 'Other'"
            src="../../../img/icon/direct-icon.png"
            alt="sent icon"
          />
          <Logo v-if="application.target === 'Assister'" class="h-6" logo="nodifi_logo" />
          <ArrowRightIcon
            v-if="application.activeAssisterSubmission && application.activeLenderSubmission"
            class="mx-1 h-4 w-4"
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
        <div class="flex max-w-[180px] flex-col gap-y-2">
          <Chip class="!justify-center !bg-gray-200 !px-3 !py-1">
            <div class="truncate text-xs font-bold text-gray-700">{{ application.type }}</div>
          </Chip>
          <Chip class="!justify-center !bg-gray-200 !px-3 !py-1">
            <div class="truncate text-xs font-bold text-gray-700">{{ application.stage }}</div>
          </Chip>
        </div>
      </div>
    </div>
  </div>
</template>
