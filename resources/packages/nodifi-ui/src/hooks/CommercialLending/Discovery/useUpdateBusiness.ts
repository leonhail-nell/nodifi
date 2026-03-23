import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CommercialEntitySchemaType } from '../../../schemas';

type UseUpdateBusiness = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateBusiness = ({ onSuccess, onError }: UseUpdateBusiness = {}) => {
  return useMutation({
    mutationFn: ({
      application,
      business,
      data,
    }: {
      application: string;
      business?: string;
      data?: Partial<CommercialEntitySchemaType> & { organisationId?: string | null };
    }) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.BusinessData, unknown>(
        `applications/${application}/forms/businesses/${business}`,
        data
      ),
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
