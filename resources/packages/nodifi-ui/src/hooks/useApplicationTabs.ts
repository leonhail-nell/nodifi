import { EnumsApplicationsProductType } from '@nodifi/types';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';
import {
  AmortisationTabs,
  ApiSubmissionsTabs,
  BusinessTabs,
  CommercialTabs,
  IndividualTabs,
  PrimaryScenarioDetailsTabs,
} from '../constants';
import { ApplicationTab } from '../types';
import { usePrimaryScenario } from './CommercialLending/Scenarios/usePrimaryScenario';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';
import { useFeatureAccess } from './useFeatureAccess';

export const useApplicationTabs = (): ApplicationTab[] => {
  const { application } = useParams();
  const { isAccessible } = useFeatureAccess();
  const { data: applicationData, isLoading } = useApplication(application);

  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();

  const { isSuccess: isSuccessPrimaryScenario } = usePrimaryScenario(application, {
    enabled: isCommercial,
  });

  const includesAmortisation = useMemo(
    () => applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding,
    [applicationData]
  );

  const includeSubmissions = useMemo(
    () =>
      (isAccessible('newSubmitViaApi') || isAccessible('directIntegrations')) &&
      applicationData &&
      applicationData.hasLenderSubmissions,
    [applicationData, isAccessible]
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
