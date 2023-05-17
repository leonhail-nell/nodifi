<script setup lang="ts">
import { DefaultLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';

defineOptions({ layout: DefaultLayout });

const dropdownItems = ref([
  { name: 'Option 1', code: 'Option 1' },
  { name: 'Option 2', code: 'Option 2' },
  { name: 'Option 3', code: 'Option 3' },
]);

const dropdownItem = ref(null);
</script>

<template>
  <Head title="Contacts" />
  <div class="grid grid-cols-1 gap-y-8 md:grid-cols-4 md:gap-x-8">
    <form class="col-span-full rounded-md bg-white shadow md:col-span-2">
      <div class="px-4 py-6 sm:p-8">
        <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">First name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Last name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="email" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="state" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <Dropdown
                class="w-full"
                id="state"
                v-model="dropdownItem"
                :options="dropdownItems"
                optionLabel="name"
                placeholder="Select One"
              ></Dropdown>
            </div>
          </div>

          <div class="col-span-full">
            <label for="street-address" class="block text-sm font-medium leading-6 text-gray-900">Street address</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">City</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Postcode</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>
        </div>
      </div>
      <div class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 px-4 py-4 sm:px-8">
        <div class="card justify-content-center flex">
          <Button label="Cancel" text />
        </div>
        <div class="card justify-content-center flex">
          <Button label="Primary" />
        </div>
      </div>
    </form>

    <form class="col-span-full rounded-md bg-white shadow md:col-span-2">
      <div class="px-4 py-6 sm:p-8">
        <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">First name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Last name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="email" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="state" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <Dropdown
                class="w-full"
                id="state"
                v-model="dropdownItem"
                :options="dropdownItems"
                optionLabel="name"
                placeholder="Select One"
              ></Dropdown>
            </div>
          </div>

          <div class="col-span-full">
            <label for="street-address" class="block text-sm font-medium leading-6 text-gray-900">Street address</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">City</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Postcode</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>
        </div>
      </div>
      <div class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 px-4 py-4 sm:px-8">
        <div class="card justify-content-center flex">
          <Button label="Cancel" outlined />
        </div>
        <div class="card justify-content-center flex">
          <Button label="Save" raised />
        </div>
      </div>
    </form>

    <form class="col-span-2 rounded-md bg-white shadow md:col-span-full">
      <div class="px-4 py-6 sm:p-8">
        <div class="grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-6">
          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">First name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-3">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Last name</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
            <div class="field">
              <InputText class="w-full" id="name1" type="email" />
            </div>
          </div>

          <div class="sm:col-span-4">
            <label for="state" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <Dropdown
                class="w-full"
                id="state"
                v-model="dropdownItem"
                :options="dropdownItems"
                optionLabel="name"
                placeholder="Select One"
              ></Dropdown>
            </div>
          </div>

          <div class="col-span-full">
            <label for="street-address" class="block text-sm font-medium leading-6 text-gray-900">Street address</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">City</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">State</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>

          <div class="sm:col-span-2">
            <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">Postcode</label>
            <div class="mt-2">
              <InputText class="w-full" id="name1" type="text" />
            </div>
          </div>
        </div>
      </div>
      <div class="flex items-center justify-end gap-x-6 border-t border-gray-900/10 px-4 py-4 sm:px-8">
        <div class="card justify-content-center flex">
          <Button label="Cancel" disabled />
        </div>
        <div class="card justify-content-center flex">
          <Button label="Save" rounded />
        </div>
      </div>
    </form>
  </div>
</template>
