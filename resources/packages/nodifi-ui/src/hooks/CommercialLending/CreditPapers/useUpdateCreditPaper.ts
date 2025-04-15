import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { CreditPaperContentSchemaType } from '../../../schemas';

const transformRequest = (data: CreditPaperContentSchemaType) => ({
  name: data.name,
  reportData: {
    ...data,
    brokerContactDetails: {
      ...data.brokerContactDetails,
      people: data.brokerContactDetails.people?.map((person) => person.id),
      group: data.brokerContactDetails.group?.id,
    },
  },
});

export const useUpdateCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      creditPaper,
      data,
    }: {
      application?: string;
      creditPaper?: string;
      data: CreditPaperContentSchemaType;
    }) => client.patch(`/applications/${application}/forms/credit-papers/${creditPaper}`, transformRequest(data)),
    onSuccess: (_, { application }) => {
      // Using `resetQueries` here due to issues with the `export` endpoint being hit based on old configuration.
      // After the PATCH above completes, this will invalidate the existing credit paper blob
      // and then fetch it again which will be based on the new configuration.
      queryClient.resetQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
