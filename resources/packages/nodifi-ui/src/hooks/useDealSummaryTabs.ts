import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CalendarMonthOutlined from '@mui/icons-material/CalendarMonthOutlined';
import DataObjectOutlined from '@mui/icons-material/DataObjectOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import EmojiEventsOutlined from '@mui/icons-material/EmojiEventsOutlined';
import EngineeringOutlined from '@mui/icons-material/EngineeringOutlined';
import ExploreOutlined from '@mui/icons-material/ExploreOutlined';
import FolderOpenOutlined from '@mui/icons-material/FolderOpenOutlined';
import NotesOutlined from '@mui/icons-material/NotesOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import WalletOutlined from '@mui/icons-material/WalletOutlined';
import { EnumsApplicationsProductType, EnumsRepaymentType, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useMemo } from 'react';
import { DetailsTab } from '../types';
import { useGetLoanSpecificDetails } from './Applications/useGetLoanSpecificDetails';
import { useApplication } from './useApplication';
import { useValidatedParams } from './useValidatedParams';

interface DealSummaryTabs {
  mainTabs: DetailsTab[];
  subTabs: DetailsTab[];
}

const DealsSummaryTabsForNewDeal: DetailsTab[] = [
  {
    label: 'Enquiry Summary',
    route: 'enquiry-summary',
    icon: ExploreOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: WalletOutlined,
  },
  {
    label: 'Application',
    route: 'application',
    icon: DescriptionOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
  {
    label: 'Data',
    route: 'data',
    icon: DataObjectOutlined,
  },
];

const DealsSummaryTabs: DetailsTab[] = [
  {
    label: 'Summary',
    route: 'summary',
    icon: SummarizeOutlined,
  },
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: NotesOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: WalletOutlined,
  },
  {
    label: 'Servicing',
    route: 'servicing',
    icon: CalculateOutlined,
  },
  {
    label: 'Application',
    route: 'application',
    icon: DescriptionOutlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Notes',
    route: 'notes',
    icon: StickyNote2Outlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
  {
    label: 'Amortisation',
    route: 'amortisation',
    icon: CalendarMonthOutlined,
  },
  {
    label: 'Data',
    route: 'data',
    icon: DataObjectOutlined,
  },
];

export const useDealSummaryTabs = (): DealSummaryTabs => {
  const { application } = useValidatedParams(['application']);
  const { data: applicationData } = useApplication(application);
  const { data: loanDetails } = useGetLoanSpecificDetails(application);

  const includesAmortisation = useMemo(
    () =>
      applicationData?.productType !== EnumsApplicationsProductType.BusinessFunding &&
      applicationData?.productType !== EnumsApplicationsProductType.RentalOperatingLease &&
      loanDetails?.repaymentType !== EnumsRepaymentType.InterestOnly,
    [applicationData, loanDetails]
  );

  const mainTabs = useMemo(() => {
    const tabs =
      applicationData?.status === NodifiEnumValuesApplicationStatus.New ? DealsSummaryTabsForNewDeal : DealsSummaryTabs;

    if (!includesAmortisation) {
      return tabs.filter((tab) => tab.route !== 'amortisation');
    }

    return tabs;
  }, [applicationData?.status, includesAmortisation]);

  const subTabs = [
    {
      label: 'Deal Summary',
      route: 'deal-summary',
      icon: EmojiEventsOutlined,
    },
    {
      label: 'Opportunity Summary',
      route: 'opportunity-summary',
      icon: EngineeringOutlined,
    },
    {
      label: 'Enquiry Summary',
      route: 'enquiry-summary',
      icon: ExploreOutlined,
    },
  ];

  return {
    mainTabs,
    subTabs: applicationData?.status === NodifiEnumValuesApplicationStatus.New ? [] : subTabs,
  };
};
