import { useSessionStorage } from '@vueuse/core';
import { type Ref } from 'vue';

export function useEmbed(): Ref<string> {
  const session = useSessionStorage('embed', '');

  return session;
}
