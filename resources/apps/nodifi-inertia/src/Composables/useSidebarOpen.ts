import { ref } from 'vue';

export function useSidebarOpen() {
  const sidebarOpen = ref(true);
  return { sidebarOpen };
}
