import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateCoPilotApplicationSchemaType } from '../../schemas/CreateCoPilotApplication.schema';

export const useCreateCoPilotApplication = () => {
  return useMutation({
    mutationFn: (data: CreateCoPilotApplicationSchemaType) =>
      clientApi.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>(
        `/partner-portal/referrals/co-pilot`,
        data
      ),
  });
};
