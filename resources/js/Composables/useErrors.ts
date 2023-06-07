import { useToast } from 'primevue/usetoast';
import { nextTick } from 'process';
import useSharedData from './useSharedData';

export default function useErrors() {
  const toast = useToast();

  function toastErrors(count = 1) {
    nextTick(() => {
      const { errors } = useSharedData();

      Object.values(errors).forEach((value, i) => {
        if (i < count) {
          toast.add({
            severity: 'error',
            summary: 'Error',
            detail: value,
            life: 3000,
          });
        }
      });
    });
  }

  return {
    toastErrors,
  };
}
