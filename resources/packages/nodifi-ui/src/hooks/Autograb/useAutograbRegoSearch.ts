import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbRegoSearch = (rego: string, state: string) => {
  return useQuery<App.Autograb.Data.VehicleData>({
    queryKey: ['autograb', 'rego', rego, state],
    queryFn: () => {
      return clientApi.get(`/autograb/vehicles/regos/${rego}`, { state });
    },
    enabled: false,
  });
};
