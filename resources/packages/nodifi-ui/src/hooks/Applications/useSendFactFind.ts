import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { SendFactFindSchemaType } from '../../schemas';

type SendFactFindRequest = {
  application?: string;
  applicantForm: SendFactFindSchemaType;
};

export const useSendFactFind = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicantForm }: SendFactFindRequest) =>
      clientApi.post(`applications/${application}/enablement/invite-applicant`, applicantForm),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
