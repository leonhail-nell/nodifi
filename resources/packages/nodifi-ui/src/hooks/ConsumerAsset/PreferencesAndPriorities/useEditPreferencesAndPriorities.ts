import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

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

type useEditPreferencesAndPriorities = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useEditPreferencesAndPriorities = ({ onSuccess, onError }: useEditPreferencesAndPriorities = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditPreferencesAndPriorities'],
    mutationFn: ({ application, preferences, priorities }: EditPreferencesAndPrioritiesRequest) =>
      client.patch(`applications/${application}/forms/preferences-and-priorities`, {
        preferences,
        priorities,
      }),
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
    onError: () => onError?.(),
  });
};
