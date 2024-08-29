import {
  EnablementEnumsIndividualDetailsStatus,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationType,
  TypeOfEnablementEnumsIndividualDetailsStatus,
  TypeOfNodifiEnumValuesApplicationType,
} from '@/types/enums';
import { ChipProps } from '@mui/material';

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
};

export const EnablementIndividualApplicationType: TypeOfNodifiEnumValuesApplicationType[] = [
  NodifiEnumValuesApplicationType.ConsumerIndividual,
  NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  NodifiEnumValuesApplicationType.ConsumerJoint,
  NodifiEnumValuesApplicationType.CommercialSoleTrader,
  NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
];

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
