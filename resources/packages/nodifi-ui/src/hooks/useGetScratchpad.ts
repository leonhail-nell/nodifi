import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsScratchpadEntityType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

interface UseGetScratchpadParams {
  entityType: TypeOfCrmEnumsScratchpadEntityType;
  entityId?: string;
}

export const useGetScratchpad = ({ entityType, entityId }: UseGetScratchpadParams) => {
  return useQuery<App.Data.Shared.Responses.ScratchpadData>({
    queryKey: ['scratchpad', entityType, entityId],
    queryFn: () => clientApi.get(`scratchpad/${entityType}/${entityId}`),
    enabled: !!entityId,
  });
};
