import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface IEditPreferencesAndPrioritiesRequest {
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
}

interface IUseEditPreferencesAndPriorities {
  onSuccess?: () => void;
  onError?: () => void;
}

export const useEditPreferencesAndPriorities = ({ onSuccess, onError }: IUseEditPreferencesAndPriorities = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditPreferencesAndPriorities'],
    mutationFn: ({ application, preferences, priorities }: IEditPreferencesAndPrioritiesRequest) =>
      clientApi.patch(`applications/${application}/forms/preferences-and-priorities`, {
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
