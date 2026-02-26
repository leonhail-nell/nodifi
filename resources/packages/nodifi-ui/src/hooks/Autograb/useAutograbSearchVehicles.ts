import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbSearchVehicles = (
  filters: {
    region?: string;
    make?: string | null;
    model?: string | null;
    badge?: string | null;
    series?: string | null;
    year?: string | null;
  } = {},
  enabled = true
) => {
  return useQuery<App.Autograb.Data.VehicleData[]>({
    queryKey: ['autograb', 'search', filters],
    queryFn: () => {
      return clientApi.get('/autograb/search', {
        region: filters.region ?? 'au',
        ...Object.fromEntries(
          Object.entries(filters).filter(([key, v]) => v !== null && v !== undefined && key !== 'region')
        ),
      });
    },
    enabled,
  });
};
