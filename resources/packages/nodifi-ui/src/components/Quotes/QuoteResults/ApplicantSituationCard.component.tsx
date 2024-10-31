import { ApplicantSituationCardProps, KeyValue } from '@/components';
import { DateFormat } from '@/constants';
import { Grid } from '@mui/material';
import { format, isValid } from 'date-fns';

export function ApplicantSituationCard({
  dateOfBirth,
  residentialStatus,
  creditHistory,
  previouslyBankrupt,
  creditScore,
}: ApplicantSituationCardProps) {
  const previouslyBankruptText = (previouslyBankrupt?: boolean) => {
    if (previouslyBankrupt === undefined) {
      return '-';
    }
    return previouslyBankrupt ? 'Yes' : 'No';
  };

  return (
    <Grid container spacing={2}>
      <Grid item md={6} xs={12}>
        <KeyValue
          keyText={'Date of Birth'}
          valueText={dateOfBirth && isValid(dateOfBirth) ? format(dateOfBirth, DateFormat.DAY_MONTH_YEAR) : '-'}
        />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Residential Status'} valueText={residentialStatus || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Credit History'} valueText={creditHistory || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Previously Bankrupt'} valueText={previouslyBankruptText(previouslyBankrupt)} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Credit Score'} valueText={creditScore || '-'} />
      </Grid>
    </Grid>
  );
}
