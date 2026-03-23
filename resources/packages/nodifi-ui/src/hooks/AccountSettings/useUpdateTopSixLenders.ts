import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { TopSixLenderSchemaType } from '../../schemas';

export const useUpdateTopSixLenders = () => {
  return useMutation({
    mutationFn: (data: TopSixLenderSchemaType) => clientApi.put(`/account-settings/group/`, data),
  });
};
