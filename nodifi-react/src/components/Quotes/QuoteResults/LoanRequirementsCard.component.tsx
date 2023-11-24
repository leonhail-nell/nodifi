import { KeyValue, LoanRequirementsCardProps } from '@/components';
import { Grid } from '@mui/material';
import currency from 'currency.js';

export function LoanRequirementsCard({
  purchasePrice,
  requiredLoanAmount,
  preferredLoanTerm,
}: LoanRequirementsCardProps) {
  return (
    <Grid container spacing={2}>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Purchase Price'} valueText={purchasePrice ? currency(purchasePrice).format() : '-'} />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue
          keyText={'Required Loan Amount'}
          valueText={requiredLoanAmount ? currency(requiredLoanAmount).format() : '-'}
        />
      </Grid>
      <Grid item lg={4} md={6} xs={12}>
        <KeyValue keyText={'Preferred Loan Term'} valueText={preferredLoanTerm ? `${preferredLoanTerm} months` : '-'} />
      </Grid>
    </Grid>
  );
}
