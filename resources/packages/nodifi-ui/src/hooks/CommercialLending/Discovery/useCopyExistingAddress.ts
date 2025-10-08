import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CopyExistingAddressDrawerSchemaType } from '../../../schemas';

interface CopyExistingAddressParams {
  application: string;
  people: string;
  data?: CopyExistingAddressDrawerSchemaType;
}

export const useCopyExistingAddress = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, data }: CopyExistingAddressParams) =>
      clientApi.post(`applications/${application}/forms/people/${people}/copy-address`, data),
    onSuccess: (_, { application, people }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.show(application, people),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.assetAndLiabilities.all(application),
      });
    },
  });
};
