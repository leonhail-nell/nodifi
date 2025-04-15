import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type UpdateSpecialPurposeVehicleParams = { application?: string; spv?: string; purpose: string };

export const useUpdateSpv = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, spv, purpose }: UpdateSpecialPurposeVehicleParams) =>
      client.patch(`applications/${application}/forms/role-tree/spv/${spv}`, { purpose }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
