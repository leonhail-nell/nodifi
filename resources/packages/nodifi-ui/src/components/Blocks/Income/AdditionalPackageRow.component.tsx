import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

export type AdditionalPackageRowProps = {
  overtimePay?: string;
  bonus?: string;
  commission?: string;
  workAllowance?: string;
};

export const AdditionalPackageRow = ({ overtimePay, bonus, commission, workAllowance }: AdditionalPackageRowProps) => {
  return (
    <Stack spacing={1}>
      <Typography variant={'h6'}>Additional Package Elements</Typography>

      <LayoutGrid columnSpacing={2} rowSpacing={1} breakPoints={{ sm: 4, md: 2 }}>
        <KeyValue keyText={'Overtime Pay /month net'} valueText={overtimePay} />

        <KeyValue keyText={'Bonus /month net'} valueText={bonus} />

        <KeyValue keyText={'Commission /month net'} valueText={commission} />

        <KeyValue keyText={'Work Allowance /month net'} valueText={workAllowance} />
      </LayoutGrid>
    </Stack>
  );
};
