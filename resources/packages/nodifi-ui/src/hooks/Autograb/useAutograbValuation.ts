import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbValuation = (vehicleId?: string | null, kms?: number) => {
  return useQuery<App.Autograb.Data.ValuationPredictionData>({
    queryKey: ['autograb', 'valuation', vehicleId, kms],
    queryFn: () => {
      return clientApi.post('/autograb/valuations/predict', {
        vehicle_id: vehicleId,
        ...(kms !== undefined && { kms }),
      });
    },
    enabled: !!vehicleId,
    placeholderData: (previousData, previousQuery) => {
      const previousVehicleId = previousQuery?.queryKey[2];
      if (previousVehicleId === vehicleId) return previousData;
      return undefined;
    },
  });
};
