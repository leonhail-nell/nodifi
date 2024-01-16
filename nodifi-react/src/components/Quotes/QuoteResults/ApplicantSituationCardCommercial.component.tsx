import { ApplicantSituationCommercialCardProps, KeyValue } from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumValuesIncomeVerificationMethod } from '@/types/enums';
import { Grid } from '@mui/material';
import { format } from 'date-fns';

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
    <Grid container spacing={2}>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Verification Method'} valueText={incomeVerificationMethod || '-'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue
          keyText={'GST Registered'}
          valueText={gstRegistration ? `Yes ${format(gstRegistration, DateFormat.DAY_MONTH_YEAR)}` : '-'}
        />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Business Type'} valueText={businessType || '-'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Asset Backed'} valueText={assetBacked || '-'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Credit Defaults'} valueText={creditDefaults || '-'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Previous Bankrupt'} valueText={previouslyBankrupt ? 'Yes' : 'No'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Credit Score'} valueText={creditScore || '-'} />
      </Grid>
    </Grid>
  );
}
