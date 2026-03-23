import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useEquifaxEnable = () => {
  return useMutation({
    mutationKey: ['useEquifaxEnable'],
    mutationFn: () => {
      return clientApi.patch<App.Data.FeatureStatusData, null>(`equifax/group/enable`);
    },
  });
};
