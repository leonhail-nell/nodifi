import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { PolicyEditFormSchemaType } from '../../schemas';

type AddPolicyRequest = {
  application: string;
  data: PolicyEditFormSchemaType;
};

export const useAddPolicy = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddPolicyRequest) =>
      clientApi.post<App.Enablement.Data.Responses.PolicyData>(`applications/${application}/enablement/policies`, data),
  });
};
