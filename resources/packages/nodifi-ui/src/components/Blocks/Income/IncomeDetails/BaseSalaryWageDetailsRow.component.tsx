import { KeyValue, LayoutGrid } from '@/components';
import { NodifiEnumKindsIncome } from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Stack, Typography } from '@mui/material';

export type BaseSalaryWageDetailsRowProps = {
  kind: string;
  netStandardPay?: string;
  incomePeriod: string | null;
  grossAnnualIncome?: string;
  netMonthlyAmount?: string;
};

export const BaseSalaryWageDetailsRow = ({
  kind,
  netStandardPay,
  incomePeriod,
  grossAnnualIncome,
  netMonthlyAmount,
}: BaseSalaryWageDetailsRowProps) => {
  return (
    <Stack spacing={1}>
      <Typography variant={'h6'}>Base Salary / Wage Details</Typography>

      <LayoutGrid columnSpacing={2} rowSpacing={1} breakPoints={{ sm: 4, md: 2 }}>
        {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
          <KeyValue keyText={'Net Standard Pay'} valueText={netStandardPay} />
        )}

        {itemDoesNotExist([NodifiEnumKindsIncome.SelfEmployed], kind) && (
          <KeyValue keyText={'Income Period'} valueText={incomePeriod} />
        )}

        <KeyValue keyText={'Gross Annual Income'} valueText={grossAnnualIncome} />

        {itemExists([NodifiEnumKindsIncome.SelfEmployed], kind) && (
          <KeyValue keyText={'Net Monthly Amount'} valueText={netMonthlyAmount} />
        )}
      </LayoutGrid>
    </Stack>
  );
};
