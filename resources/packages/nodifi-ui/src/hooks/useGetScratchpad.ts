import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetScratchpad = ({
  application,
  collection,
  individual,
  organisation,
}: {
  application?: string;
  collection?: string;
  individual?: string;
  organisation?: string;
} = {}) => {
  return useQuery<App.Crm.Data.Responses.NoteData>({
    queryKey: ['shared', 'scratchpad'],
    queryFn: () =>
      clientApi.get('shared/scratchpad', {
        application,
        collection,
        individual,
        organisation,
      }),
    enabled: !!application || !!collection || !!individual || !!organisation,
  });
};
