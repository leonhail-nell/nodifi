import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { SetIntroducerSchemaType } from '../schemas';

export const useUpdateDealIntroducer = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: { application: string; data: SetIntroducerSchemaType }) =>
      clientApi.patch(`deals/${application}/introducer`, {
        source: data.leadSource,
        introducerGroupId: data.introducerGroupId,
        introducerUserId: data.introducerUserId,
        introducerSupportUserId: data.introducerSupportUserId,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
