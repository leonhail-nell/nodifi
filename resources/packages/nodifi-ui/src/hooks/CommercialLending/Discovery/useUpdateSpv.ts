import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdateSpecialPurposeVehicleParams = { application?: string; spv?: string; purpose: string };

export const useUpdateSpv = () => {
  return useMutation({
    mutationFn: ({ application, spv, purpose }: UpdateSpecialPurposeVehicleParams) =>
      clientApi.patch(`applications/${application}/forms/role-tree/spv/${spv}`, { purpose }),
  });
};
