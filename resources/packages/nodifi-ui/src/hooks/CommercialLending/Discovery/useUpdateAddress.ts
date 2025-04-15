import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditAddressDrawerSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

type UpdateAddressRequest = {
  application: string;
  people: string;
  occupancy: string;
  data?: EditAddressDrawerSchemaType;
};

export const useUpdateAddress = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, occupancy, data }: UpdateAddressRequest) =>
      client.patch(`applications/${application}/forms/people/${people}/addresses/${occupancy}`, data),
    onSuccess: (_, { application, people, occupancy }) => {
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.people.show(application, people),
      });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.people.address(application, occupancy),
      });
      queryClient.invalidateQueries({
        queryKey: QueryKeys.applications.forms.people.expensesAccommodation(application, people),
      });
    },
  });
};
