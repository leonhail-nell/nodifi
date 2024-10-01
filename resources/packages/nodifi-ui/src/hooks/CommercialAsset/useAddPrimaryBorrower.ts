import { useHttpClientContext } from '@/providers';
import { CommercialEntitySchemaType } from '@/schemas';
import { useMutation } from '@tanstack/react-query';

type AddBusinessParams = {
  application?: string;
};

type AddBusinessRequest = AddBusinessParams &
  (
    | {
        data: {
          selectExisting: true;
          businessId: string;
          partKindId?: string;
          kindId: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
          kindId: string;
        } & CommercialEntitySchemaType;
      }
  );

export const useAddPrimaryBorrower = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, data }: AddBusinessRequest) =>
      client.post(`applications/${application}/forms/commercial-asset/primary-borrower`, data),
  });
};
