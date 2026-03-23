import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { IndividualBusinessDetailsSchemaType } from '../../../schemas';

export const useUpdateBusinessDetails = ({ onSuccess, onError }: { onSuccess?: () => void; onError?: () => void }) => {
  return useMutation({
    mutationFn: ({
      application,
      person,
      data,
    }: {
      application: string;
      person: string;
      data?: IndividualBusinessDetailsSchemaType;
    }) => {
      return clientApi.patch<App.ApplicationForms.People.Data.Responses.BusinessDetailsData, unknown>(
        `applications/${application}/forms/people/${person}/business-details`,
        data
      );
    },
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
