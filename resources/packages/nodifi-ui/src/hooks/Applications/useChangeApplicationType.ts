import { useHttpClientContext } from '@/providers';
import { ChangeApplicationTypeSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface useChangeApplicationTypeRequest {
  application?: string;
  data: ChangeApplicationTypeSchemaType;
}

export const useChangeApplicationType = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationTypeRequest) =>
      client.patch(`applications/${application}/enablement/change-application-type`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['getApplication', application]);
      queryClient.resetQueries(['useGetApplicationType', application]);
      queryClient.resetQueries(['useGetLenderFlow', application]);
      queryClient.resetQueries(['useEnablementIndividualDetails', application]);
      queryClient.resetQueries(['useGetLoanSpecificDetails', application]);
      queryClient.resetQueries(['useEntityStructureRoleTree', application]);
      queryClient.resetQueries(['useRoleTree', application]);
      queryClient.resetQueries(['useGetPrimaryBorrower', application]);
      queryClient.resetQueries(['useExistingBusinesses', application]);
      queryClient.resetQueries(['useExistingPeople', application]);
      queryClient.resetQueries(['useIndividualDetails', application]);
    },
  });
};
