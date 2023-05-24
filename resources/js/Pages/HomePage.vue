<script setup lang="ts">
import { DefaultLayout } from '@/Layouts';
import { EllipsisVerticalIcon } from '@heroicons/vue/24/outline';
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { onMounted, ref } from 'vue';
import ProductService from '../Services/productService';

defineOptions({ layout: DefaultLayout });

const stats = [
  { name: 'Total Subscribers', stat: '71,897' },
  { name: 'Avg. Open Rate', stat: '58.16%' },
  { name: 'Avg. Click Rate', stat: '24.57%' },
];

const projects = [
  { name: 'Graph API', initials: 'GA', href: '#', members: 16, bgColor: 'bg-pink-600' },
  { name: 'Component Design', initials: 'CD', href: '#', members: 12, bgColor: 'bg-purple-600' },
  { name: 'Templates', initials: 'T', href: '#', members: 16, bgColor: 'bg-yellow-500' },
  { name: 'React Components', initials: 'RC', href: '#', members: 8, bgColor: 'bg-green-500' },
];

onMounted(() => {
  ProductService.getProductsMini().then((data) => (products.value = data));
});

const products = ref();
</script>

<template>
  <Head title="Home" />
  <div>
    <h2 class="text-sm font-medium text-gray-500">Last 30 days</h2>
    <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
      <div
        v-for="item in stats"
        :key="item.name"
        class="overflow-hidden rounded-lg bg-primary-500 px-4 py-5 text-primary-text shadow sm:p-6"
      >
        <dt class="truncate text-sm font-medium">{{ item.name }}</dt>
        <dd class="mt-1 text-3xl font-semibold tracking-tight">{{ item.stat }}</dd>
      </div>
    </dl>
  </div>
  <div>
    <h2 class="text-sm font-medium text-gray-500">Pinned Projects</h2>
    <ul role="list" class="mt-3 grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
      <li v-for="project in projects" :key="project.name" class="col-span-1 flex rounded-md shadow-sm">
        <div
          :class="[
            project.bgColor,
            'flex w-16 flex-shrink-0 items-center justify-center rounded-l-md text-sm font-medium text-white',
          ]"
        >
          {{ project.initials }}
        </div>
        <div
          class="flex flex-1 items-center justify-between truncate rounded-r-md border-b border-r border-t border-gray-200 bg-white"
        >
          <div class="flex-1 truncate px-4 py-2 text-sm">
            <a :href="project.href" class="font-medium text-gray-900 hover:text-gray-600">{{ project.name }}</a>
            <p class="text-gray-500">{{ project.members }} Members</p>
          </div>
          <div class="flex-shrink-0 pr-2">
            <button
              type="button"
              class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-transparent bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            >
              <span class="sr-only">Open options</span>
              <EllipsisVerticalIcon class="h-5 w-5" aria-hidden="true" />
            </button>
          </div>
        </div>
      </li>
    </ul>
  </div>
  <div class="card overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
    <DataTable :value="products" table-style="min-width: 50rem">
      <Column field="code" sortable header="Code"></Column>
      <Column field="name" sortable header="Name"></Column>
      <Column field="category" sortable header="Category"></Column>
      <Column field="quantity" sortable header="Quantity"></Column>
    </DataTable>
  </div>
  <div>
    <h2 class="text-sm font-medium text-gray-500">Colour Swatches</h2>
    <h2 class="my-2 text-sm font-medium text-gray-500">Primary</h2>
    <dl class="grid grid-cols-5 gap-5 sm:grid-cols-11">
      <div
        v-for="colour in [
          'bg-primary-50',
          'bg-primary-100',
          'bg-primary-200',
          'bg-primary-300',
          'bg-primary-400',
          'bg-primary-500',
          'bg-primary-600',
          'bg-primary-700',
          'bg-primary-800',
          'bg-primary-900',
          'bg-primary-950',
        ]"
        :key="colour"
        class="overflow-hidden rounded-lg px-4 py-5 text-primary-text shadow sm:p-6"
        :class="[`${colour}`]"
      ></div>
    </dl>
  </div>
  <div>
    <h2 class="my-2 text-sm font-medium text-gray-500">Secondary</h2>
    <dl class="grid grid-cols-5 gap-5 sm:grid-cols-11">
      <div
        v-for="colour in [
          'bg-secondary-50',
          'bg-secondary-100',
          'bg-secondary-200',
          'bg-secondary-300',
          'bg-secondary-400',
          'bg-secondary-500',
          'bg-secondary-600',
          'bg-secondary-700',
          'bg-secondary-800',
          'bg-secondary-900',
          'bg-secondary-950',
        ]"
        :key="colour"
        class="overflow-hidden rounded-lg px-4 py-5 text-primary-text shadow sm:p-6"
        :class="[`${colour}`]"
      ></div>
    </dl>
  </div>
  <div>
    <h2 class="my-2 text-sm font-medium text-gray-500">Tertiary</h2>
    <dl class="grid grid-cols-5 gap-5 sm:grid-cols-11">
      <div
        v-for="colour in [
          'bg-tertiary-50',
          'bg-tertiary-100',
          'bg-tertiary-200',
          'bg-tertiary-300',
          'bg-tertiary-400',
          'bg-tertiary-500',
          'bg-tertiary-600',
          'bg-tertiary-700',
          'bg-tertiary-800',
          'bg-tertiary-900',
          'bg-tertiary-950',
        ]"
        :key="colour"
        class="overflow-hidden rounded-lg px-4 py-5 text-primary-text shadow sm:p-6"
        :class="[`${colour}`]"
      ></div>
    </dl>
  </div>
</template>
