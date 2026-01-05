import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useBusinessDetails = (
  application: string,
  person?: string,
  options?: { throwOnError: boolean; enabled?: boolean }
) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.people.businessDetails(application, person || ''),
    queryFn: (): Promise<App.ApplicationForms.People.Data.Responses.BusinessDetailsData> =>
      clientApi.get(`applications/${application}/forms/people/${person}/business-details`),
    enabled: !!person && (options?.enabled ?? true),
    select: (data: App.ApplicationForms.People.Data.Responses.BusinessDetailsData) => ({
      ...data,
      anzsicCode: data.industry || null,
      gstRegistrationDate: data.gstRegisteredDate ? new Date(data.gstRegisteredDate) : null,
      abnRegistrationDate: data.abnRegisteredDate ? new Date(data.abnRegisteredDate) : null,
      address: data.primaryBusinessAddress || null,
    }),
    ...options,
  });
};
