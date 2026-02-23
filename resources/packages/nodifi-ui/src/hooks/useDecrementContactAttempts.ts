import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseDecrementContactAttemptsParams = {
  application: string;
};

export const useDecrementContactAttempts = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: UseDecrementContactAttemptsParams) =>
      clientApi.post(`deals/${application}/contact-attempts/decrement`),
    onMutate: async ({ application }) => {
      await queryClient.cancelQueries({ queryKey: ['deals', application, 'enquiry-summary'] });

      const previous = queryClient.getQueryData<App.Crm.Deals.Data.Responses.EnquirySummaryData>([
        'deals',
        application,
        'enquiry-summary',
      ]);

      queryClient.setQueryData<App.Crm.Deals.Data.Responses.EnquirySummaryData>(
        ['deals', application, 'enquiry-summary'],
        (old) => (old && old.numberOfAttempts > 0 ? { ...old, numberOfAttempts: old.numberOfAttempts - 1 } : old)
      );

      return { previous };
    },
    onError: (_, { application }, context) => {
      if (context?.previous) {
        queryClient.setQueryData(['deals', application, 'enquiry-summary'], context.previous);
      }
    },
    onSettled: (_, __, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });
    },
  });
};
