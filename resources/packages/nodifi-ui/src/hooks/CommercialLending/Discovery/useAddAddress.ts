import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditAddressDrawerSchemaType } from '../../../schemas';

export const useAddAddress = () => {
  return useMutation({
    mutationFn: ({
      application,
      people,
      data,
    }: {
      application: string;
      people: string;
      data?: EditAddressDrawerSchemaType;
    }) => clientApi.post(`applications/${application}/forms/people/${people}/addresses`, { ...data }),
  });
};
