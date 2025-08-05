import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseSendClientPortalInviteType = {
  application: string;
  personId: string;
  factFindEnabled: boolean;
};

export const useSendClientPortalInvite = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, personId, factFindEnabled }: UseSendClientPortalInviteType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/send-invite`, {
        personId,
        factFindEnabled,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });
    },
  });
};
