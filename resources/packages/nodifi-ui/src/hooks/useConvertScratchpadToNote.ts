import { clientApi } from '@nodifi/client-api';
import { CrmEnumsScratchpadEntityType, TypeOfCrmEnumsScratchpadEntityType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UseConvertScratchpadToNoteParams {
  entityType: TypeOfCrmEnumsScratchpadEntityType;
  entityId: string;
}

export const useConvertScratchpadToNote = (applicationId?: string) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ entityType, entityId }: UseConvertScratchpadToNoteParams) =>
      clientApi.post(`scratchpad/${entityType}/${entityId}/convert-to-note`),
    meta: { skipGlobalInvalidation: true },
    onSuccess: (_, { entityType, entityId }) => {
      queryClient.invalidateQueries({
        queryKey: ['scratchpad', entityType, entityId],
      });
      queryClient.invalidateQueries({ queryKey: ['deals', applicationId, 'enquiry-summary'] });

      // Invalidate appropriate notes queries based on entity type
      if (entityType === CrmEnumsScratchpadEntityType.Individuals) {
        queryClient.invalidateQueries({
          queryKey: ['individuals', entityId, 'notes'],
        });
      } else if (entityType === CrmEnumsScratchpadEntityType.Organisations) {
        queryClient.invalidateQueries({
          queryKey: ['organisations', entityId, 'notes'],
        });
      } else if (entityType === CrmEnumsScratchpadEntityType.Applications) {
        queryClient.invalidateQueries({
          queryKey: ['applications', entityId, 'notes'],
        });
      }
    },
  });
};
