<script setup lang="ts">
import ReactWrapper from '@/Components/React/ReactWrapper.vue';
import { PlainLayout } from '@/Layouts';
import { Head } from '@inertiajs/vue3';
import { SecurityIncidentReport } from 'nodifi-react';

defineOptions({ layout: PlainLayout });
</script>

<template>
  <Head title="Security Incident Report" />
  <ReactWrapper :component="SecurityIncidentReport" />
</template>
