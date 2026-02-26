import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbVinSearch = (vin: string) => {
  return useQuery<App.Autograb.Data.VehicleData>({
    queryKey: ['autograb', 'vin', vin],
    queryFn: () => {
      return clientApi.get(`/autograb/vehicles/vins/${vin}`);
    },
    enabled: false,
  });
};
