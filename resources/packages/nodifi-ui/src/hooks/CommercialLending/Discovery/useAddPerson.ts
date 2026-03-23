import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AddPersonSchemaType } from '../../../schemas';

type AddPersonParams = {
  application?: string;
  node?: string;
};

export type AddPersonRequest = AddPersonParams &
  (
    | {
        data: {
          selectExisting: true;
          personId: string;
          partKindId?: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          partKindId?: string;
        } & AddPersonSchemaType;
      }
  );

export const useAddPerson = () => {
  return useMutation({
    mutationFn: ({ application, node, data }: AddPersonRequest) =>
      clientApi.post(`applications/${application}/forms/role-tree/${node}/add-person`, {
        ...data,
      }),
  });
};
