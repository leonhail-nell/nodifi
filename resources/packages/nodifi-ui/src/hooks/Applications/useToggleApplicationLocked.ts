import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface IUseToggleApplicationLocked {
  application?: string;
}

export const useToggleApplicationLocked = () => {
  return useMutation({
    mutationFn: ({ application }: IUseToggleApplicationLocked) =>
      clientApi.patch(`applications/${application}/enablement/toggle-application-locked`),
  });
};
