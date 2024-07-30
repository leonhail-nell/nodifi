import { useHttpClientContext } from '@/providers';
import { EditAddressDrawerSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateAddressRequest = {
  application?: string;
  people?: string;
  occupancy?: string;
  data?: EditAddressDrawerSchemaType;
};

export const useUpdateAddress = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, occupancy, data }: UpdateAddressRequest) =>
      client.patch(`applications/${application}/forms/people/${people}/addresses/${occupancy}`, data),
    onSuccess: () => {
      queryClient.invalidateQueries(['usePersonAddresses']);
      queryClient.invalidateQueries(['useCopyableAddresses']);
      queryClient.invalidateQueries(['useAddress']);
      queryClient.invalidateQueries(['useAssetsAndLiabilities']);
      queryClient.invalidateQueries(['useOwnerOccupiedProperty']);
      queryClient.invalidateQueries(['useInvestmentProperty']);
      queryClient.invalidateQueries(['useAccommodationExpenses']);
    },
  });
};
