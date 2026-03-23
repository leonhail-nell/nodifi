import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import {
  CreateReferralFormSchemaType,
  CreateReferralFormSummarySchemaType,
  CreateReferringPartnerFormSchemaType,
} from '../../schemas';

type CreateReferralRequest =
  | CreateReferralFormSchemaType
  | (CreateReferralFormSchemaType & (CreateReferralFormSummarySchemaType | CreateReferringPartnerFormSchemaType));

export const useCreateReferral = () => {
  return useMutation({
    mutationFn: (data: CreateReferralRequest & { files?: File[] }) =>
      clientApi.post<App.PartnerPortal.Referrals.Data.Responses.ReferralData>('/partner-portal/referrals/', data, {
        headers: { 'Content-Type': 'multipart/form-data' },
      }),
  });
};
