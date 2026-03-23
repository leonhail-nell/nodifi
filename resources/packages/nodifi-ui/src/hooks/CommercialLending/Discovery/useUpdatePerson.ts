import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditPersonDetailsSchemaType } from '../../../schemas';

interface IUseUpdatePerson {
  onSuccess?: () => void;
  onError?: () => void;
}

export const useUpdatePerson = ({ onSuccess, onError }: IUseUpdatePerson = {}) => {
  return useMutation({
    mutationKey: ['useUpdatePerson'],
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: Partial<EditPersonDetailsSchemaType> & { individualId?: string | null };
    }) =>
      clientApi.patch<App.ApplicationForms.People.Data.Responses.PersonData, unknown>(
        `applications/${application}/forms/people/${person}`,
        data
      ),
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
