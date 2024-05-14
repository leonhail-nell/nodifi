import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type EditPreferencesAndPrioritiesRequest = {
  application: string;
  preferences?: {
    preferredLoanAmount: string;
    preferredBalloon: string;
    personalLoanReason: string | null;
    preferredTerm: string | null;
    preferredSettlement: string | null;
    preferredPayment: string;
    preferredFrequency: string | null;
    additionalPayments: boolean | null;
    preferredLender: string;
    lenderReason: string;
  };
  priorities?: {
    customerPriorities: string[];
    otherCustomerPriorities: string;
  };
};

export const useEditPreferencesAndPriorities = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditPreferencesAndPriorities'],
    mutationFn: ({ application, preferences, priorities }: EditPreferencesAndPrioritiesRequest) =>
      client.patch(`applications/${application}/forms/preferences-and-priorities`, {
        preferences,
        priorities,
      }),
    onSuccess: () => queryClient.invalidateQueries(['usePreferencesAndPriorities', application]),
  });
};
