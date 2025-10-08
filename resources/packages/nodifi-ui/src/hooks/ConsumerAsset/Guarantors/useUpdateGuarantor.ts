import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateGuarantorParams = { application?: string; guarantor?: string; purpose: string };

export const useUpdateGuarantor = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, guarantor, purpose }: UpdateGuarantorParams) =>
      clientApi.patch(`applications/${application}/forms/role-tree/guarantor/${guarantor}`, { purpose }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.all(application ?? ''),
      });
    },
  });
};
