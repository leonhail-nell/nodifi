import { KeyValue, LayoutGrid } from '@/components';
import { NodifiEnumKindsIncome } from '@/types/enums';
import { itemExists } from '@/utils';

type IncomeSituationRowProps = {
  kind: string;
  incomeSituation?: string;
  startDate?: string;
  endDate?: string;
  time?: string;
  noIncomeReason?: string;
  employmentStatus?: string;
  jobTitle?: string;
};

export const IncomeSituationRow = ({
  kind,
  incomeSituation,
  startDate,
  endDate,
  time,
  noIncomeReason,
  employmentStatus,
  jobTitle,
}: IncomeSituationRowProps) => {
  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ sm: 4, md: 2 }}>
      <KeyValue keyText={'Income Situation'} valueText={incomeSituation} />

      <KeyValue keyText={'Start Date'} valueText={startDate} />

      <KeyValue keyText={'End Date'} valueText={endDate} />

      <KeyValue keyText={'Time'} valueText={time} />

      {itemExists([NodifiEnumKindsIncome.NoIncome], kind) && (
        <KeyValue keyText={'No Income Reason'} valueText={noIncomeReason} />
      )}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) && (
        <KeyValue keyText={'Employment Status'} valueText={employmentStatus} />
      )}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
        <KeyValue keyText={'Job Title'} valueText={jobTitle} />
      )}
    </LayoutGrid>
  );
};
