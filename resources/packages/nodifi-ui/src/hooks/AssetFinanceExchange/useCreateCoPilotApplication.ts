import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { CreateCoPilotApplicationSchemaType } from '../../schemas/CreateCoPilotApplication.schema';

export const useCreateCoPilotApplication = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: CreateCoPilotApplicationSchemaType) =>
      client.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(`/partner-portal/referrals/co-pilot`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['partner-portal'] });
    },
  });
};
