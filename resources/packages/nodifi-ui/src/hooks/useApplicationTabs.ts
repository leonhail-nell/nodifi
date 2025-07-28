import { EnumsApplicationsProductType } from '@nodifi/types';
import { useMemo } from 'react';
import { useLocation, useParams } from 'react-router-dom';
import {
  AmortisationTabs,
  ApiSubmissionsTabs,
  BusinessTabs,
  CommercialTabs,
  IndividualTabs,
  PrimaryScenarioDetailsTabs,
} from '../constants';
import { ApplicationTab } from '../types';
import { useGetLenderSubmissions } from './Applications/useGetLenderSubmissions';
import { usePrimaryScenario } from './CommercialLending/Scenarios/usePrimaryScenario';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';
import { useCurrentUser } from './useCurrentUser';

export const useApplicationTabs = (): ApplicationTab[] => {
  const { application } = useParams();
  const { pathname } = useLocation();
  const { data: applicationData, isLoading } = useApplication(application);
  const { data: user } = useCurrentUser();
  const { data: lenderSubmissionsData } = useGetLenderSubmissions(
    application,
    user?.user.features.newSubmitViaApi &&
      !applicationData?.applicationUserContext?.isCoPilotReferredBy &&
      pathname.includes(ApiSubmissionsTabs[0].route)
  );

  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();

  const { isSuccess: isSuccessPrimaryScenario } = usePrimaryScenario(application, {
    enabled: isCommercial,
  });

  const includesAmortisation = useMemo(
    () => applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding,
    [applicationData]
  );

  const includeSubmissions = useMemo(
    () => lenderSubmissionsData && lenderSubmissionsData?.length > 0,
    [lenderSubmissionsData]
  );

  if (isLoading) {
    return [];
  }

  if (isCommercial) {
    return [
      ...(isSuccessPrimaryScenario ? PrimaryScenarioDetailsTabs : []),
      ...CommercialTabs,
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
    ];
  }

  if (isBusiness) {
    return [
      ...BusinessTabs,
      ...(includesAmortisation ? AmortisationTabs : []),
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
    ];
  }

  if (isIndividualNotForBusiness || isIndividualForBusiness) {
    return [
      ...IndividualTabs,
      ...(includesAmortisation ? AmortisationTabs : []),
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
    ];
  }

  throw new Error('Unsupported application type.');
};
