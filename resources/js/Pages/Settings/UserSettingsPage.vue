<script setup lang="ts">
import { SettingsTabs } from '@/Components/Common';
import useSharedData from '@/Composables/useSharedData';
import useTheme from '@/Composables/useTheme';
import { UserSettingsPages } from '@/Constants';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';

withDefaults(
  defineProps<{
    status2FA?: boolean;
  }>(),
  {
    status2FA: false,
  }
);

const { user } = useSharedData();
const { setColours } = useTheme();

const defaultGroupForm = useForm({ default_group_id: user.defaultGroup?.id });
const authenticationForm = useForm({});

function onChangeDefaultGroup() {
  return defaultGroupForm
    .transform((data) => ({ ...data, redirect: true }))
    .put(route('inertia.settings.user.default-group.update'), {
      onSuccess: setColours,
    });
}

function onSetup2FA() {
  return authenticationForm.get(route('inertia.settings.user.two-factor-authentication.index'));
}

function onDisable2FA() {
  return authenticationForm.delete(route('inertia.settings.user.two-factor-authentication.delete'));
}
</script>

<template>
  <div>
    <Head title="User Settings" />

    <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
      <div class="col-span-12">
        <div class="text-xl font-bold uppercase tracking-widest text-primary-400">Settings</div>
        <div class="text-4xl font-bold text-gray-800">User</div>
      </div>

      <div class="col-span-12 rounded-md bg-white p-6 drop-shadow-md">
        <SettingsTabs :selected="UserSettingsPages.User" />

        <div class="divide-y divide-white/5">
          <div class="mx-auto grid max-w-6xl grid-cols-1 gap-x-8 gap-y-10 px-4 py-16 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
              <h2 class="text-base font-semibold leading-7">Personal Information</h2>
            </div>
            <div class="col-span-2 border-t border-gray-100">
              <dl class="divide-y divide-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                  <dt class="text-sm font-medium leading-6 text-gray-900">Full Name</dt>
                  <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.name }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                  <dt class="text-sm font-medium leading-6 text-gray-900">Username</dt>
                  <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.username }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                  <dt class="text-sm font-medium leading-6 text-gray-900">Email Address</dt>
                  <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.email }}</dd>
                </div>
              </dl>
            </div>

            <div>
              <h2 class="text-base font-semibold leading-7">Default Group</h2>
            </div>
            <div class="col-span-2 border-t border-gray-100">
              <dl class="divide-y divide-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                  <div class="col-span-2 flex items-end">
                    <div class="w-full">
                      <div class="text-sm font-medium leading-6 text-gray-900">Select Default Group</div>
                      <div class="mt-2 w-full">
                        <Dropdown
                          class="w-full"
                          v-model="defaultGroupForm.default_group_id"
                          :options="user.groups"
                          option-label="name"
                          option-value="id"
                          @change="onChangeDefaultGroup"
                        ></Dropdown>
                      </div>
                    </div>
                  </div>
                </div>
              </dl>
            </div>

            <div>
              <h2 class="text-base font-semibold leading-7">Two Factor Authentication</h2>
            </div>
            <div ckass="col-span-2 border-t border-gray-100">
              <dl class="divide-y divide-gray-100">
                <div class="px-4 sm:grid-cols-3 sm:gap-4 sm:px-0">
                  <div class="col-span-2 flex items-center">
                    <div class="w-full">
                      <div class="col-span-3 mt-2 flex items-center">
                        <Button
                          type="submit"
                          :label="!status2FA ? 'Enable 2FA' : 'Disable 2FA'"
                          :disabled="authenticationForm.processing"
                          @click="!status2FA ? onSetup2FA() : onDisable2FA()"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
