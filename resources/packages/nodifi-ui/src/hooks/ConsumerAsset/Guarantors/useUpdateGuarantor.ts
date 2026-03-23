import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdateGuarantorParams = { application?: string; guarantor?: string; purpose: string };

export const useUpdateGuarantor = () => {
  return useMutation({
    mutationFn: ({ application, guarantor, purpose }: UpdateGuarantorParams) =>
      clientApi.patch(`applications/${application}/forms/role-tree/guarantor/${guarantor}`, { purpose }),
  });
};
