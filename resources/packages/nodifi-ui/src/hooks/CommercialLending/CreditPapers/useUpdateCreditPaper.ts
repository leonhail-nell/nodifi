import { useHttpClientContext } from '@/providers';
import { CreditPaperContentSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'credit-papers'] });
    },
  });
};
