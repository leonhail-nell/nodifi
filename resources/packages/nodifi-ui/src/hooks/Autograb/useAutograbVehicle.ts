import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbVehicle = (vehicleId?: string | null) => {
  return useQuery<App.Autograb.Data.VehicleData>({
    queryKey: ['autograb', 'vehicle', vehicleId],
    queryFn: () => {
      return clientApi.get(`/autograb/vehicles/${vehicleId}`);
    },
    enabled: !!vehicleId,
  });
};
