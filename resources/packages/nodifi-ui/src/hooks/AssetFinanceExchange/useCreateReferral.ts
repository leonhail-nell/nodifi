import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import {
  CreateReferralFormSchemaType,
  CreateReferralFormSummarySchemaType,
  CreateReferringPartnerFormSchemaType,
} from '../../schemas';

type CreateReferralRequest =
  | CreateReferralFormSchemaType
  | (CreateReferralFormSchemaType & (CreateReferralFormSummarySchemaType | CreateReferringPartnerFormSchemaType));

export const useCreateReferral = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (data: CreateReferralRequest & { files?: File[] }) =>
      clientApi.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>('/partner-portal/referrals/', data, {
        headers: { 'Content-Type': 'multipart/form-data' },
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['partner-portal'] });
    },
  });
};
