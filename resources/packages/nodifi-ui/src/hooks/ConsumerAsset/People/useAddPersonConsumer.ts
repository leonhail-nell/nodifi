import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AddPersonConsumerDrawerSchemaType } from '../../../schemas';

type AddPersonConsumerRequest = {
  application: string;
  data: AddPersonConsumerDrawerSchemaType;
};

export const useAddPersonConsumer = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddPersonConsumerRequest) => {
      return clientApi.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/people`,
        data
      );
    },
  });
};
