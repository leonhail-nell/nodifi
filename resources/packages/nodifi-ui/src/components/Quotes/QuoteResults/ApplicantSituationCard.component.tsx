import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface ApplicantSituationCardProps {
  dateOfBirth?: Date;
  residentialStatus?: string;
  creditHistory?: string;
  previouslyBankrupt?: boolean;
  creditScore?: string;
}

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
    <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <KeyValue
        keyText={'Date of Birth'}
        valueText={dateOfBirth ? format(dateOfBirth, DateFormat.DAY_MONTH_YEAR) : '-'}
      />
      <KeyValue keyText={'Residential Status'} valueText={residentialStatus || '-'} />
      <KeyValue keyText={'Credit History'} valueText={creditHistory || '-'} />
      <KeyValue keyText={'Previously Bankrupt'} valueText={previouslyBankruptText(previouslyBankrupt)} />
      <KeyValue keyText={'Credit Score'} valueText={creditScore || '-'} />
    </LayoutGrid>
  );
}
