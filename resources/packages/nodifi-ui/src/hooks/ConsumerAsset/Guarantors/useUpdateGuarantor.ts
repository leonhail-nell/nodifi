import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

type UpdateGuarantorParams = { application?: string; guarantor?: string; purpose: string };

export const useUpdateGuarantor = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, guarantor, purpose }: UpdateGuarantorParams) =>
      clientApi.patch(`applications/${application}/forms/role-tree/guarantor/${guarantor}`, { purpose }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.roleTree.all(application ?? ''),
      });
    },
  });
};
