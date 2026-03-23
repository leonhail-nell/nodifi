import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmEnumsScratchpadEntityType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UseUpdateScratchpadParams {
  entityType: TypeOfCrmEnumsScratchpadEntityType;
  entityId: string;
  content: string;
}

export const useUpdateScratchpad = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ entityType, entityId, content }: UseUpdateScratchpadParams) =>
      clientApi.patch<App.Data.Shared.Responses.ScratchpadData>(`scratchpad/${entityType}/${entityId}`, { content }),
    meta: {
      skipGlobalInvalidation: true,
    },
    onSuccess: (_, { entityType, entityId }) => {
      queryClient.invalidateQueries({ queryKey: ['scratchpad', entityType, entityId] });
    },
  });
};
