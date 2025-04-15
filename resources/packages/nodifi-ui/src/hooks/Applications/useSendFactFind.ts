import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SendFactFindSchemaType } from '../../schemas';

type SendFactFindRequest = {
  application?: string;
  applicantForm: SendFactFindSchemaType;
};

export const useSendFactFind = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, applicantForm }: SendFactFindRequest) =>
      client.post(`applications/${application}/enablement/invite-applicant`, applicantForm),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
