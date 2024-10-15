import {
  EnablementEnumsIndividualDetailsStatus,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesPaymentTerm,
  NodifiEnumValuesSaleType,
  TypeOfEnablementEnumsIndividualDetailsStatus,
  TypeOfNodifiEnumValuesApplicationType,
} from '@/types/enums';
import {
  CalculateOutlined,
  DescriptionOutlined,
  FolderOpenOutlined,
  LanOutlined,
  Notes,
  RequestQuoteOutlined,
  SvgIconComponent,
  Wallet,
} from '@mui/icons-material';
import { ChipProps } from '@mui/material';
import { ApplicationType } from './common';

export const IndividualDetailsStatusVariant: Record<
  TypeOfEnablementEnumsIndividualDetailsStatus,
  ChipProps['variant']
> = {
  [EnablementEnumsIndividualDetailsStatus.NotSent]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Sent]: 'info',
  [EnablementEnumsIndividualDetailsStatus.Signed]: 'success',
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

export const enablementPages: {
  label: string;
  route: string;
  icon: SvgIconComponent;
  applicationType: Array<keyof typeof ApplicationType>;
}[] = [
  {
    label: 'Loan Details',
    route: 'loan-details',
    icon: Notes,
    applicationType: [ApplicationType.individual, ApplicationType.business],
  },
  {
    label: 'Entities',
    route: 'entities',
    icon: LanOutlined,
    applicationType: [ApplicationType.business],
  },
  {
    label: 'Securities',
    route: 'securities',
    icon: Wallet,
    applicationType: [ApplicationType.individual, ApplicationType.business],
  },
  {
    label: 'Servicing',
    route: 'servicing',
    icon: CalculateOutlined,
    applicationType: [ApplicationType.individual],
  },
  {
    label: 'Application',
    route: 'application',
    icon: DescriptionOutlined,
    applicationType: [ApplicationType.individual, ApplicationType.business],
  },
  {
    label: 'Documents',
    route: 'documents',
    icon: FolderOpenOutlined,
    applicationType: [ApplicationType.individual, ApplicationType.business],
  },
  {
    label: 'Quotes',
    route: 'quotes',
    icon: RequestQuoteOutlined,
    applicationType: [ApplicationType.individual, ApplicationType.business],
  },
];

export const SaleTypeOptions = [
  {
    label: NodifiEnumValuesSaleType.Dealer,
    value: NodifiEnumValuesSaleType.Dealer,
  },
  {
    label: NodifiEnumValuesSaleType.PreApproval,
    value: NodifiEnumValuesSaleType.PreApproval,
  },
  {
    label: NodifiEnumValuesSaleType.PrivateSale,
    value: NodifiEnumValuesSaleType.PrivateSale,
  },
  {
    label: NodifiEnumValuesSaleType.Purchase,
    value: NodifiEnumValuesSaleType.Purchase,
  },
  {
    label: NodifiEnumValuesSaleType.Refinance,
    value: NodifiEnumValuesSaleType.Refinance,
  },
  {
    label: NodifiEnumValuesSaleType.SaleBuyback,
    value: NodifiEnumValuesSaleType.SaleBuyback,
  },
  {
    label: NodifiEnumValuesSaleType.TopUp,
    value: NodifiEnumValuesSaleType.TopUp,
  },
  {
    label: NodifiEnumValuesSaleType.Variation,
    value: NodifiEnumValuesSaleType.Variation,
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
