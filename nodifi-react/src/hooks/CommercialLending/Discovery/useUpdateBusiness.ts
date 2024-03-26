import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useUpdateBusiness = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      business,
      data,
    }: {
      application?: string;
      business?: string;
      data?: CommercialEntitySchemaType;
    }) => client.patch(`applications/${application}/forms/businesses/${business}`, data),
  });
};
