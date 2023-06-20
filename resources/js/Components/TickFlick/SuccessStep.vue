<script setup lang="ts">
import Message from 'primevue/message';

// eslint-disable-next-line @typescript-eslint/no-explicit-any
defineProps<{ form: any }>();
</script>

<template>
  <div class="grid grid-cols-1 px-6 lg:grid-cols-2">
    <div class="mt-4 overflow-hidden sm:rounded-lg">
      <div class="px-4 py-6 sm:px-6">
        <h3 class="text-xl font-semibold leading-7 text-gray-900">Summary</h3>
        <p class="mt-1 max-w-2xl text-sm leading-6 text-gray-500">Information included in the referral.</p>
      </div>
      <div class="border-t border-gray-200 drop-shadow-lg">
        <dl class="divide-y divide-gray-200">
          <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-900">Full name</dt>
            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
              {{ form['person_1_first_name'] }} {{ form['person_1_last_name'] }}
            </dd>
          </div>
          <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-900">Email address</dt>
            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
              {{ form['person_1_email'] }}
            </dd>
          </div>
          <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-900">Contact number</dt>
            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">
              {{ form['person_1_mobile'] }}
            </dd>
          </div>
          <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
            <dt class="text-sm font-medium text-gray-900">Loan type</dt>
            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ form['loan_type'] }}</dd>
          </div>
        </dl>
      </div>
    </div>
    <div class="lg:pl-6">
      <Message class="drop-shadow-sm" severity="success" :closable="false" :pt="{ icon: { class: '!flex-none' } }">
        <div class="font-bold">Send Referral</div>
        <div class="font-light">Your Referral has been sent to us</div>
      </Message>
      <Message class="drop-shadow-sm" severity="success" :closable="false" :pt="{ icon: { class: '!flex-none' } }">
        <div class="font-bold">Invite Applicant To Edit</div>
        <div class="font-light">
          We have emailed an invitation to the primary applicant, to give them access to this application
        </div>
      </Message>
    </div>
  </div>
</template>
