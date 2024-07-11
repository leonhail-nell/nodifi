<script setup lang="ts">
import { PageContainer } from '@/Components';
import { Title } from '@/Components/Afx';
import { useSharedData } from '@/Composables';
import { UserCircleIcon } from '@heroicons/vue/24/outline';
import { Head, useForm } from '@inertiajs/vue3';
import { route } from 'momentum-trail';
import Button from 'primevue/button';

withDefaults(
  defineProps<{
    status2FA?: boolean;
  }>(),
  {
    status2FA: false,
  }
);

const { user } = useSharedData();

const authenticationForm = useForm({});

function onSetup2FA() {
  return authenticationForm.get(route('inertia.settings.user.two-factor-authentication.index'));
}

function onDisable2FA() {
  return authenticationForm.delete(route('inertia.settings.user.two-factor-authentication.delete'));
}
</script>

<template>
  <Head title="User Settings" />

  <PageContainer>
    <div class="p-6">
      <Title page="My Account" :icon="UserCircleIcon" />

      <div class="divide-y divide-white/5">
        <div class="mx-auto grid grid-cols-1 gap-6 px-4 md:grid-cols-3">
          <div>
            <h2 class="text-base font-semibold leading-7">Personal Information</h2>
          </div>
          <div class="col-span-2 border-t border-gray-100">
            <dl class="divide-y divide-gray-100">
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-bold leading-6 text-gray-900">Full Name</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.name }}</dd>
              </div>
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-bold leading-6 text-gray-900">Username</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.username }}</dd>
              </div>
              <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                <dt class="text-sm font-bold leading-6 text-gray-900">Email Address</dt>
                <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ user.email }}</dd>
              </div>
            </dl>
          </div>

          <div>
            <h2 class="text-base font-semibold leading-7">Two Factor Authentication</h2>
          </div>
          <div class="col-span-2 border-t border-gray-100">
            <dl class="divide-y divide-gray-100">
              <div class="px-4 sm:grid-cols-3 sm:gap-4 sm:px-0">
                <div class="col-span-2 flex items-center">
                  <div class="w-full">
                    <div class="col-span-3 mt-2 flex items-center">
                      <Button
                        type="submit"
                        :label="!status2FA ? 'Enable 2FA' : '2FA is Enabled'"
                        :disabled="authenticationForm.processing || status2FA"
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
  </PageContainer>
</template>
