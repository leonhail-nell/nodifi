<script setup lang="ts">
import { ContactCard } from '@/Components';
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

  <div class="grid grid-cols-6 gap-6 md:grid-cols-12">
    <div class="col-span-12 mb-8">
      <div class="text-4xl font-bold text-gray-800">Contact Us</div>
    </div>
  </div>
  <div class="col-span-12 mb-10 rounded-md bg-white p-6 drop-shadow-md">
    <div class="mx-auto mt-8 text-center">
      <p class="text-lg leading-8 text-gray-600">
        <b>Referral Hub Support - </b> <a href="tel:{{referralHubPhoneNumber}}">{{ referralHubPhoneNumber }}</a>
      </p>
      <p class="text-lg leading-8 text-gray-600">
        <b>Scenarios and Training</b> - <a href="tel:1300769417">1300 769 417</a>
      </p>
      <p class="text-lg leading-8 text-gray-600">Monday to Friday 9am to 5pm (Sydney Time)</p>
    </div>
    <div class="py-10" v-for="(employees, name) in props.teams" :key="name">
      <div class="mx-auto max-w-7xl px-6 text-center lg:px-8">
        <div class="mx-auto lg:mx-0">
          <h2 class="text-4xl font-bold text-gray-800">{{ name }}</h2>
        </div>
        <ul role="list" class="mx-auto mt-20 grid grid-cols-1 gap-8 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
          <li v-for="employee in employees" :key="employee.name">
            <ContactCard :contact="employee" />
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>
