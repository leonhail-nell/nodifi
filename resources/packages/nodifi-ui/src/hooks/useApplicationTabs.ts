import DataObjectOutlined from '@mui/icons-material/DataObjectOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsProductType, EnumsCrm, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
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
import { usePrimaryScenario } from './CommercialLending/Scenarios/usePrimaryScenario';
import { useApplication } from './useApplication';
import { useApplicationType } from './useApplicationType';
import { useCurrentUser } from './useCurrentUser';

export const useApplicationTabs = (): DetailsTab[] => {
  const { application } = useParams();
  const { data: applicationData, isPending } = useApplication(application);
  const { data: currentUser } = useCurrentUser();
  const { isCommercial, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness } = useApplicationType();
  const { isSuccess: isSuccessPrimaryScenario } = usePrimaryScenario(application, {
    enabled: isCommercial,
  });

  const isNewCRM = currentUser?.user?.defaultGroup?.crm === EnumsCrm.NewCRM;

  const summaryTab = useMemo(() => {
    if (!isNewCRM || isCommercial) {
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
  }, [isNewCRM, isCommercial, applicationData?.status]);

  const filterCrmTabs = useCallback(
    (tabs: DetailsTab[]) => {
      if (!isNewCRM) {
        return tabs.filter((tab) => tab.route !== paths.applications.application.notes.path);
      }

      return tabs;
    },
    [isNewCRM]
  );

  const dataTab = useMemo(
    () =>
      isNewCRM
        ? [
            {
              label: 'Data',
              route: 'data',
              icon: DataObjectOutlined,
            },
          ]
        : [],
    [isNewCRM]
  );

  const includesAmortisation = useMemo(
    () => applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding,
    [applicationData]
  );

  const includeSubmissions = useMemo(() => applicationData && applicationData.hasLenderSubmissions, [applicationData]);

  if (isPending) {
    return [];
  }

  if (isCommercial) {
    return [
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
