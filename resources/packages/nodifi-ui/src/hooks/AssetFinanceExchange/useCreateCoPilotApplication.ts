import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateCoPilotApplicationSchemaType } from '../../schemas/CreateCoPilotApplication.schema';

export const useCreateCoPilotApplication = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: CreateCoPilotApplicationSchemaType) =>
      clientApi.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(
        `/partner-portal/referrals/co-pilot`,
        data
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['partner-portal'] });
    },
  });
};
