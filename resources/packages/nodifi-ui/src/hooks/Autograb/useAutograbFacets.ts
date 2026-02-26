import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAutograbFacets = (
  facet: string,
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
  return useQuery<App.Autograb.Data.FacetItemData[]>({
    queryKey: ['autograb', 'facets', facet, filters],
    queryFn: () => {
      return clientApi.get('/autograb/facets', {
        facet,
        region: filters.region ?? 'au',
        ...Object.fromEntries(
          Object.entries(filters).filter(([key, v]) => v !== null && v !== undefined && key !== 'region')
        ),
      });
    },
    enabled,
  });
};
