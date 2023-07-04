<script setup lang="ts">
import { SettingsTabs } from '@/Components/Common';
import useSharedData from '@/Composables/useSharedData';
import { Head } from '@inertiajs/vue3';

const { user } = useSharedData();
</script>

<template>
  <Head title="Settings" />

  <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
    <div class="col-span-12">
      <div class="text-xl font-bold uppercase tracking-widest text-primary-400">Settings</div>
      <div class="text-4xl font-bold text-gray-800">User</div>
    </div>

    <div class="col-span-12 rounded-md bg-white p-6 drop-shadow-md">
      <SettingsTabs selected="User" />

      <div class="divide-y divide-white/5">
        <div class="grid max-w-7xl grid-cols-1 gap-x-8 gap-y-10 px-4 py-16 sm:px-6 md:grid-cols-3 lg:px-8">
          <div>
            <h2 class="text-base font-semibold leading-7">Personal Information</h2>
          </div>

          <div class="col-span-2 border-t border-gray-100">
            <dl class="divide-y divide-gray-100">
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-medium leading-6 text-gray-900">Full name</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.name }}</dd>
              </div>
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-medium leading-6 text-gray-900">Username</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.username }}</dd>
              </div>
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-medium leading-6 text-gray-900">Email address</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.email }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
