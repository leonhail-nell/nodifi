import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CopyExistingAddressDrawerSchemaType } from '../../../schemas';

interface CopyExistingAddressParams {
  application: string;
  people: string;
  data?: CopyExistingAddressDrawerSchemaType;
}

export const useCopyExistingAddress = () => {
  return useMutation({
    mutationFn: ({ application, people, data }: CopyExistingAddressParams) =>
      clientApi.post(`applications/${application}/forms/people/${people}/copy-address`, data),
  });
};
