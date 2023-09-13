<script setup lang="ts">
import { ContactCard, PageContainer, Title } from '@/Components';
import { DefaultLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
  teams: { [name: string]: App.Data.ContactData[] };
  referralHubPhoneNumber: string;
}>();

defineOptions({ layout: DefaultLayout });
</script>

<template>
  <Head title="Contacts" />

  <PageContainer>
    <Title page="Home" sub-page="Contact Us" />

    <div class="mt-8 grid w-full grid-cols-1 md:w-1/2 md:grid-cols-3">
      <div class="flex flex-col">
        <p class="text-gray-400">Referral Hub Support</p>
        <a class="text-lg font-bold leading-8 text-gray-900" href="tel:{{referralHubPhoneNumber}}">{{
          referralHubPhoneNumber
        }}</a>
      </div>
      <div class="flex flex-col">
        <p class="text-gray-400">Scenarios and Training</p>
        <a class="text-lg font-bold leading-8 text-gray-900" href="tel:1300769417">1300 769 417</a>
      </div>
      <div class="flex flex-col">
        <p class="text-gray-400">Opening Hours</p>
        <p class="text-lg font-bold leading-8 text-gray-900">Monday to Friday 9am to 5pm (Sydney Time)</p>
      </div>
    </div>

    <div class="mt-16" v-for="(employees, name) in props.teams" :key="name">
      <div class="flex flex-col">
        <h2 class="text-3xl font-bold text-gray-800">{{ name }}</h2>
        <ul role="list" class="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
          <li v-for="employee in employees" :key="employee.name">
            <ContactCard :contact="employee" />
          </li>
        </ul>
      </div>
    </div>
  </PageContainer>
</template>
