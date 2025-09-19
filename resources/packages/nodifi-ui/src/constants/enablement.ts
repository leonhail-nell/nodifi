import BalanceOutlined from '@mui/icons-material/BalanceOutlined';
import CalculateOutlined from '@mui/icons-material/CalculateOutlined';
import CalendarMonth from '@mui/icons-material/CalendarMonth';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import FolderOpenOutlined from '@mui/icons-material/FolderOpenOutlined';
import LanOutlined from '@mui/icons-material/LanOutlined';
import Notes from '@mui/icons-material/Notes';
import PlaylistAddCheckCircleOutlined from '@mui/icons-material/PlaylistAddCheckCircleOutlined';
import RequestQuoteOutlined from '@mui/icons-material/RequestQuoteOutlined';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import Wallet from '@mui/icons-material/Wallet';
import { ChipProps } from '@mui/material/Chip';
import {
  EnablementEnumsIndividualDetailsStatus,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesPaymentTerm,
  NodifiEnumValuesSaleType,
  TypeOfEnablementEnumsIndividualDetailsStatus,
  TypeOfNodifiEnumValuesApplicationType,
} from '@nodifi/types';
import { ApplicationTab } from '../types';

export const TargetMarketDeterminationLink = 'https://nodifi.app.box.com/s/yxwbuombboifh3hc08tvx5lb6br3boc7';

export const IndividualDetailsStatusVariant: Record<
  TypeOfEnablementEnumsIndividualDetailsStatus,
  ChipProps['variant']
> = {
  [EnablementEnumsIndividualDetailsStatus.NotSent]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Sent]: 'info',
  [EnablementEnumsIndividualDetailsStatus.Signed]: 'success',
  [EnablementEnumsIndividualDetailsStatus.ManuallySigned]: 'success',
  [EnablementEnumsIndividualDetailsStatus.NotSigned]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Active]: 'success',
  [EnablementEnumsIndividualDetailsStatus.Disabled]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Expired]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Void]: 'error',
} as const;

export const EnablementIndividualApplicationType: TypeOfNodifiEnumValuesApplicationType[] = [
  NodifiEnumValuesApplicationType.ConsumerIndividual,
  NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  NodifiEnumValuesApplicationType.ConsumerJoint,
  NodifiEnumValuesApplicationType.CommercialSoleTrader,
  NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
] as const;

export const EnablementApplicationStatusStageOptions = {
  [NodifiEnumValuesApplicationStatus.New]: [
    NodifiEnumValuesApplicationStage.New,
    NodifiEnumValuesApplicationStage.AttemptedContact,
    NodifiEnumValuesApplicationStage.OwnerAssigned,
  ],
  [NodifiEnumValuesApplicationStatus.Draft]: [NodifiEnumValuesApplicationStage.Active],
  [NodifiEnumValuesApplicationStatus.Review]: [
    NodifiEnumValuesApplicationStage.WaitingOnDocs,
    NodifiEnumValuesApplicationStage.AppDocsReceivedNotChecked,
    NodifiEnumValuesApplicationStage.ReadyForSubmission,
    NodifiEnumValuesApplicationStage.ApplicationFormsSent,
    NodifiEnumValuesApplicationStage.ApplicationReview,
  ],
  [NodifiEnumValuesApplicationStatus.Submitted]: [
    NodifiEnumValuesApplicationStage.SubmittedToLender,
    NodifiEnumValuesApplicationStage.ReferredByLender,
    NodifiEnumValuesApplicationStage.DeferredByLender,
  ],
  [NodifiEnumValuesApplicationStatus.Approved]: [
    NodifiEnumValuesApplicationStage.ApprovedWithConditions,
    NodifiEnumValuesApplicationStage.TaxInvoiceRequested,
    NodifiEnumValuesApplicationStage.InsuranceOfferingSent,
    NodifiEnumValuesApplicationStage.FinalModificationsRFS,
    NodifiEnumValuesApplicationStage.FinalModificationsWOAA,
    NodifiEnumValuesApplicationStage.FinalModificationsApproved,
  ],
  [NodifiEnumValuesApplicationStatus.Committed]: [
    NodifiEnumValuesApplicationStage.LoanDocsRequested,
    NodifiEnumValuesApplicationStage.DocumentsSentToClient,
    NodifiEnumValuesApplicationStage.PartDocsReceived,
    NodifiEnumValuesApplicationStage.DocsReceivedNotChecked,
    NodifiEnumValuesApplicationStage.SentForSettlement,
    NodifiEnumValuesApplicationStage.SuspendedSettlement,
    NodifiEnumValuesApplicationStage.CommittedReworkRequired,
  ],
  [NodifiEnumValuesApplicationStatus.ClosedLost]: [
    NodifiEnumValuesApplicationStage.ClosedLost,
    NodifiEnumValuesApplicationStage.ReferredOut,
  ],
  [NodifiEnumValuesApplicationStatus.ClosedWon]: [NodifiEnumValuesApplicationStage.ClosedWon],
} as const;

export const SaleTypeOptions = [
  {
    label: NodifiEnumValuesSaleType.Dealer,
    value: NodifiEnumValuesSaleType.Dealer,
  },
  {
    label: NodifiEnumValuesSaleType.PrivateSale,
    value: NodifiEnumValuesSaleType.PrivateSale,
  },
  {
    label: NodifiEnumValuesSaleType.Refinance,
    value: NodifiEnumValuesSaleType.Refinance,
  },
  {
    label: NodifiEnumValuesSaleType.SaleBuyback,
    value: NodifiEnumValuesSaleType.SaleBuyback,
  },
] as const;

export const PaymentTermOptions = [
  {
    label: NodifiEnumValuesPaymentTerm.InAdvance,
    value: NodifiEnumValuesPaymentTerm.InAdvance,
  },
  {
    label: NodifiEnumValuesPaymentTerm.InArrears,
    value: NodifiEnumValuesPaymentTerm.InArrears,
  },
] as const;

export const IndividualTabs: ApplicationTab[] = [
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: Notes,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: Wallet,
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
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
  },
];

export const BusinessTabs: ApplicationTab[] = [
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: Notes,
  },
  {
    label: 'Entities',
    route: 'entities',
    icon: LanOutlined,
  },
  {
    label: 'Purchases',
    route: 'purchases',
    icon: Wallet,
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
];

export const CommercialTabs: ApplicationTab[] = [
  {
    label: 'Entities',
    route: 'entities',
    icon: LanOutlined,
  },
  {
    label: 'Feasibility',
    route: 'feasibility',
    icon: BalanceOutlined,
  },
  {
    label: 'Credit Papers',
    route: 'credit-papers',
    icon: DescriptionOutlined,
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
  },
];

export const PrimaryScenarioDetailsTabs: ApplicationTab[] = [
  {
    label: 'Scenario',
    route: 'primary-scenario-details',
    icon: PlaylistAddCheckCircleOutlined,
  },
];

export const AmortisationTabs: ApplicationTab[] = [
  {
    label: 'Amortisation',
    route: 'amortisation',
    icon: CalendarMonth,
  },
];

export const ApiSubmissionsTabs: ApplicationTab[] = [
  {
    route: 'api-submissions',
    label: 'API Submissions',
    icon: SendOutlinedIcon,
  },
];
