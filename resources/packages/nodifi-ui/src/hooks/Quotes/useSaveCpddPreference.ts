import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CpddPreferenceSchemaType } from '../../schemas';

type SaveCpddPreferenceRequest = {
  application: string;
  applicationQuote: string;
  data: CpddPreferenceSchemaType & {
    lender: TypeOfEnumsLenderSlug | null;
    otherLenderName?: string;
  };
};

export const useSaveCpddPreference = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, data }: SaveCpddPreferenceRequest) =>
      clientApi.post(`applications/${application}/enablement/quotes/${applicationQuote}/cpdd-preference`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
