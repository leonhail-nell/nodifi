import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface IUseToggleFactFindAccess {
  application?: string;
}

export const useToggleFactFindAccess = () => {
  return useMutation({
    mutationFn: ({ application }: IUseToggleFactFindAccess) =>
      clientApi.patch(`applications/${application}/enablement/client-portal/toggle-fact-find-access`),
  });
};
