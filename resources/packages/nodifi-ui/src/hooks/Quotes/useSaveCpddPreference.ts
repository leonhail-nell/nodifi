import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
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
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicationQuote, data }: SaveCpddPreferenceRequest) =>
      client.post(`applications/${application}/enablement/quotes/${applicationQuote}/cpdd-preference`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
