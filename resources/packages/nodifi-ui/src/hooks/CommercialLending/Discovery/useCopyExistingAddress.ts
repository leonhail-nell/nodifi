import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CopyExistingAddressDrawerSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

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
        queryKey: QueryKeys.applications.forms.people.show(application, people),
      });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.assetAndLiabilities.all(application),
      });
    },
  });
};
