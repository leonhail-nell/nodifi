import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { crmDataFromUser, fetchApplicationType, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { isAxiosError } from 'axios';
import { redirect } from 'react-router';

interface ApplicationLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

const fetchPrimaryScenario = async ({ queryClient, application }: ApplicationLoaderProps) =>
  await queryClient.fetchQuery<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData | null>({
    queryKey: queryKeys.applications.forms.commercialScenarios.primary(application || ''),
    queryFn: async () => {
      try {
        return await clientApi.get(`applications/${application}/forms/commercial-scenarios/primary`);
      } catch (error) {
        if (isAxiosError(error) && error.response?.status === 404) {
          return null;
        }

        throw error;
      }
    },
  });

export const applicationLoader = async ({ queryClient, application }: ApplicationLoaderProps) => {
  const userData = await queryClient.fetchQuery<{
    user: App.Data.UserData;
    tenant: App.Data.TenantData;
  }>({
    queryKey: queryKeys.users.current,
    queryFn: () => clientApi.get('users/current-user'),
  });
  const { isNewCRM } = crmDataFromUser(userData.user);

  const { isCommercial } = await fetchApplicationType({ queryClient, application });
  const primary = isCommercial ? await fetchPrimaryScenario({ queryClient, application }) : null;

  if (isNewCRM) {
    return redirect(paths.applications.application.summary.href(application));
  }

  if (isCommercial) {
    if (primary?.id) {
      return redirect(paths.applications.application.primaryScenarioDetails.href(application));
    }

    return redirect(paths.applications.application.entities.href(application));
  }

  return redirect(paths.applications.application.loanDetails.href(application));
};
