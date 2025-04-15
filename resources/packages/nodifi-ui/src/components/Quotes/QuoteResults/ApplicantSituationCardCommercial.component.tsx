import { NodifiEnumValuesIncomeVerificationMethod } from '@nodifi/types';
import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface ApplicantSituationCommercialCardProps {
  verificationMethod?: string;
  gstRegistration?: Date;
  businessType?: string;
  assetBacked?: string;
  creditDefaults?: string;
  previouslyBankrupt?: boolean;
  creditScore?: string;
}

export function ApplicantSituationCardCommercial({
  verificationMethod,
  gstRegistration,
  businessType,
  assetBacked,
  creditDefaults,
  previouslyBankrupt,
  creditScore,
}: ApplicantSituationCommercialCardProps) {
  // Self dec is displayed as 'No Doc' on the frontend
  const incomeVerificationMethod =
    verificationMethod === NodifiEnumValuesIncomeVerificationMethod.SelfDeclaration
      ? NodifiEnumValuesIncomeVerificationMethod.NoDocumentation
      : verificationMethod;

  return (
    <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
      <KeyValue keyText={'Verification Method'} valueText={incomeVerificationMethod || '-'} />
      <KeyValue
        keyText={'GST Registered'}
        valueText={gstRegistration ? `Yes ${format(gstRegistration, DateFormat.DAY_MONTH_YEAR)}` : '-'}
      />
      <KeyValue keyText={'Business Type'} valueText={businessType || '-'} />
      <KeyValue keyText={'Asset Backed'} valueText={assetBacked || '-'} />
      <KeyValue keyText={'Credit Defaults'} valueText={creditDefaults || '-'} />
      <KeyValue keyText={'Previous Bankrupt'} valueText={previouslyBankrupt ? 'Yes' : 'No'} />
      <KeyValue keyText={'Credit Score'} valueText={creditScore || '-'} />
    </LayoutGrid>
  );
}
