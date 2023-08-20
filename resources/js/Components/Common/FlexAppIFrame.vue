<script setup lang="ts">
import { useSharedData } from '@/Composables';
import { after, before, trim } from '@/Services/string';
import queryString from 'query-string';
import { computed } from 'vue';

const props = defineProps<{
  token: string;
  source: string;
}>();

const { tenant, user } = useSharedData();

const mountedSource = computed(() => {
  const query = queryString.parse(after(props.source.trim(), '?'));
  query.embed = 'nodifi';
  query.access_token = props.token;

  return (
    trim(tenant.nodifiCloudUrl, '/', ' ') +
    '/' +
    trim(user.defaultGroup?.slug ?? 'nodifi', '/', ' ') +
    '/' +
    trim(before(props.source, '?'), '/', ' ') +
    '?' +
    queryString.stringify(query)
  );
});
</script>

<template>
  <div class="h-full w-full overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
    <iframe class="h-full w-full" :src="mountedSource" />
  </div>
</template>
