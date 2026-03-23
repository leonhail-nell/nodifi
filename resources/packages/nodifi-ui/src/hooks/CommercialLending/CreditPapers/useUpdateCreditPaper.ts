import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation({
    mutationFn: ({
      application,
      creditPaper,
      data,
    }: {
      application?: string;
      creditPaper?: string;
      data: CreditPaperContentSchemaType;
    }) => clientApi.patch(`/applications/${application}/forms/credit-papers/${creditPaper}`, transformRequest(data)),
  });
};
