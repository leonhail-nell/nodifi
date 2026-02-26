import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbVehiclePhoto = (vehicleId?: string | null) => {
  return useQuery<App.Autograb.Data.VehiclePhotoData>({
    queryKey: ['autograb', 'vehicle', vehicleId, 'photo'],
    queryFn: () => {
      return clientApi.get(`/autograb/vehicles/${vehicleId}/photos`);
    },
    enabled: !!vehicleId,
  });
};
