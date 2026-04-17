import DataObjectOutlined from '@mui/icons-material/DataObjectOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsProductType, EnumsRepaymentType, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router';
import {
  AmortisationTabs,
  ApiSubmissionsTabs,
  BusinessTabs,
  CommercialTabs,
  IndividualTabs,
  PrimaryScenarioDetailsTabs,
} from '../constants';
import { DetailsTab } from '../types';
import { useGetLoanSpecificDetails } from './Applications/useGetLoanSpecificDetails';
import { usePrimaryScenario } from './CommercialLending/Scenarios/usePrimaryScenario';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';
import { useCurrentUser } from './useCurrentUser';

export const useApplicationTabs = (): DetailsTab[] => {
  const { application } = useParams();
  const { data: applicationData, isPending } = useApplication(application);
  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();
  const { isSuccess: isSuccessPrimaryScenario } = usePrimaryScenario(application, {
    enabled: isCommercial,
  });
  const { isStandalone, isNewCrm } = useCurrentUser();
  const { data: loanDetails } = useGetLoanSpecificDetails(application);

  const summaryTab = useMemo(() => {
    if (!isNewCrm) {
      return [];
    }

    if (applicationData?.status === NodifiEnumValuesApplicationStatus.New) {
      return [
        {
          label: 'Enquiry Summary',
          route: 'summary',
          icon: ExploreOutlined,
        },
      ];
    }

    return [
      {
        label: 'Summary',
        route: 'summary',
        icon: SummarizeOutlined,
      },
    ];
  }, [isNewCrm, applicationData?.status]);

  const filterCrmTabs = useCallback(
    (tabs: DetailsTab[]) => {
      if (!isNewCrm && !isStandalone) {
        return tabs.filter((tab) => tab.route !== paths.applications.application.notes.path);
      }

      return tabs;
    },
    [isNewCrm, isStandalone]
  );

  const dataTab = useMemo(
    () =>
      isNewCrm
        ? [
            {
              label: 'Data',
              route: 'data',
              icon: DataObjectOutlined,
            },
          ]
        : [],
    [isNewCrm]
  );

  const includesAmortisation = useMemo(
    () =>
      applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding &&
      applicationData?.productType !== EnumsApplicationsProductType.RentalOperatingLease &&
      loanDetails?.repaymentType !== EnumsRepaymentType.InterestOnly,
    [applicationData, loanDetails]
  );

  const includeSubmissions = useMemo(() => applicationData && applicationData.hasLenderSubmissions, [applicationData]);

  if (isPending) {
    return [];
  }

  if (isCommercial) {
    return [
      ...summaryTab,
      ...(isSuccessPrimaryScenario ? PrimaryScenarioDetailsTabs : []),
      ...filterCrmTabs(CommercialTabs),
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
      ...dataTab,
    ];
  }

  if (isBusiness) {
    return [
      ...summaryTab,
      ...filterCrmTabs(BusinessTabs),
      ...(includesAmortisation ? AmortisationTabs : []),
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
      ...dataTab,
    ];
  }

  if (isIndividualNotForBusiness || isIndividualForBusiness) {
    return [
      ...summaryTab,
      ...filterCrmTabs(IndividualTabs),
      ...(includesAmortisation ? AmortisationTabs : []),
      ...(includeSubmissions ? ApiSubmissionsTabs : []),
      ...dataTab,
    ];
  }

  throw new Error('Unsupported application type.');
};
