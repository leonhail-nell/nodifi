import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditAddressDrawerSchemaType } from '../../../schemas';

type UpdateAddressRequest = {
  application: string;
  people: string;
  occupancy: string;
  data?: EditAddressDrawerSchemaType;
};

export const useUpdateAddress = () => {
  return useMutation({
    mutationFn: ({ application, people, occupancy, data }: UpdateAddressRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${people}/addresses/${occupancy}`, data),
  });
};
