import { clientApi } from '@nodifi/client-api';
import {
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  TypeOfNodifiEnumValuesAppLoanType,
} from '@nodifi/types';
import { QueryKeys } from '@nodifi/ui';
import { QueryClient } from '@tanstack/react-query';
import { isAxiosError } from 'axios';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

interface ApplicationTypeProps {
  queryClient: QueryClient;
  application?: string;
}

export const fetchApplicationType = async ({ queryClient, application }: ApplicationTypeProps) => {
  const applicationData = await queryClient.fetchQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: TypeOfNodifiEnumValuesAppLoanType;
    }
  >({
    queryKey: QueryKeys.applications.show(application || ''),
    queryFn: () => clientApi.get(`applications/${application}`),
  });

  return {
    isIndividualForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === true,
    isIndividualNotForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === false,
    isBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Business && applicationData.isCommercial === true,
    isCommercial: applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialLending,
  };
};

interface ApplicationLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const fetchPrimaryScenario = async ({ queryClient, application }: ApplicationLoaderProps) =>
  await queryClient.fetchQuery<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData | null>({
    queryKey: QueryKeys.applications.forms.commercialScenarios.primary(application || ''),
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
  const { isCommercial } = await fetchApplicationType({ queryClient, application });

  const primary = isCommercial ? await fetchPrimaryScenario({ queryClient, application }) : null;

  if (isCommercial) {
    if (primary?.id) {
      return redirect(paths.applications.application.primaryScenarioDetails.href(application));
    }

    return redirect(paths.applications.application.entities.href(application));
  }

  return redirect(paths.applications.application.loanDetails.href(application));
};
