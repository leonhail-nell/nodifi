<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { PlainLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';
import { SecurityIncidentReport } from 'nodifi-ui';

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Security Incident Report" />
  <ReactWrapper :component="SecurityIncidentReport" />
</template>
