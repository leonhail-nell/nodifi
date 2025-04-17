<script setup lang="ts">
  import { PageContainer, ReactWrapper } from '@/Components';
  import { Title } from '@/Components/Afx';
  import { useSharedData } from '@/Composables';
  import { UserCircleIcon } from '@heroicons/vue/24/outline';
  import { Head, useForm } from '@inertiajs/vue3';
  import { AccountDetails } from '@nodifi/features';
  import { route } from 'momentum-trail';
  import Button from 'primevue/button';

  withDefaults(
    defineProps<{
      token: string;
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
      <Title
        page="My Account"
        :icon="UserCircleIcon"
      />

      <ReactWrapper
        :token="token"
        :component="AccountDetails"
        :full-page="false"
        :data="{ user }"
      />

      <div class="divide-y divide-white/5">
        <div class="mx-auto grid grid-cols-1 gap-2 md:grid-cols-3">
          <div>
            <h2 class="text-[16px] font-semibold leading-7">Two Factor Authentication</h2>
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
