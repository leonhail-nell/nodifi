import { EditPersonDetailsSchemaType } from '@/pages/CommercialLending/Discovery/editPersonDetails.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useUpdatePerson = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application?: string;
      person?: string;
      data?: EditPersonDetailsSchemaType;
    }) => client.patch(`applications/${application}/forms/people/${person}`, data),
  });
};
