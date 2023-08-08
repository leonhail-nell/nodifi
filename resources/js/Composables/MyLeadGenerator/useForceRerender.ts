import type { Ref } from 'vue';
import { nextTick, ref } from 'vue';

export function useForceRerender() {
  const renderComponent = ref(true);

  async function forceRerender(ref: Ref, newValue: unknown) {
    renderComponent.value = false;
    await nextTick();
    ref.value = newValue;
    renderComponent.value = true;
  }

  return { renderComponent, forceRerender };
}
