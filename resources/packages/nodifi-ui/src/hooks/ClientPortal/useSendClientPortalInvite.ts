import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseSendClientPortalInviteType = {
  application: string;
  personId: string;
  factFind: boolean;
};

export const useSendClientPortalInvite = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, personId, factFind }: UseSendClientPortalInviteType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/send-invite`, {
        personId,
        factFind,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });
    },
  });
};
