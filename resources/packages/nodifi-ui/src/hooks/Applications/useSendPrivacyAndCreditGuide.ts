import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

type SendPrivacyAndCreditGuideRequest = {
  application?: string;
  person?: string;
};

export const useSendPrivacyAndCreditGuide = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person }: SendPrivacyAndCreditGuideRequest) =>
      client.post(`applications/${application}/enablement/send-privacy-policy/${person}`),
    onSuccess: (_, { application }) => {
      // Allow us to get the current document URL
      queryClient.resetQueries({
        queryKey: ['applications', application, 'enablement', 'privacy-policy-recipients'],
      });
      // Refresh document statuses on the role tree for business and commercial applications
      queryClient.resetQueries({
        queryKey: ['applications', application, 'forms', 'role-tree'],
      });
      // Refresh document statuses on pills for individual applications
      queryClient.resetQueries({
        queryKey: ['applications', application, 'enablement', 'individual-details'],
      });
    },
  });
};
