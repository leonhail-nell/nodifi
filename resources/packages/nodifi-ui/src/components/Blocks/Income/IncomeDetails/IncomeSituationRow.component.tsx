import { KeyValue, LayoutGrid } from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { itemExists } from '@/utils';
import { Box } from '@mui/material';
import { format } from 'date-fns';

type IncomeSituationRowProps = {
  kind: string;
  incomeSituation: string | null;
  startDate: string | null;
  endDate: string | null;
  time: string;
  noIncomeReason: string | null;
  employmentStatus: string | null;
  jobTitle: string;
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

      <KeyValue keyText={'Start Date'} valueText={startDate && format(startDate, DateFormat.DAY_MONTH_YEAR)} />

      <Box>
        {incomeSituation === NodifiEnumValuesIncomeSituation.Previous && (
          <KeyValue keyText={'End Date'} valueText={endDate && format(endDate, DateFormat.DAY_MONTH_YEAR)} />
        )}
      </Box>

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
