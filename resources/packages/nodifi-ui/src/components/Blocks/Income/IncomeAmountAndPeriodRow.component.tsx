import { Box } from '@mui/material';
import { NodifiEnumKindsIncome } from '@nodifi/types';
import { itemExists } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

type IncomeAmountAndPeriodRowProps = {
  period: string | null;
  kind: string;
  amount?: string;
  netMonthlyAmount?: string;
};

export const IncomeAmountAndPeriodRow = ({ amount, period, netMonthlyAmount, kind }: IncomeAmountAndPeriodRowProps) => {
  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ sm: 6, md: 2 }}>
      <KeyValue keyText={'Income Amount'} valueText={amount} />

      <KeyValue keyText={'Income Period'} valueText={period} />

      <Box />

      {itemExists(
        [
          NodifiEnumKindsIncome.Dividends,
          NodifiEnumKindsIncome.OtherInvestment,
          NodifiEnumKindsIncome.PrivatePension,
          NodifiEnumKindsIncome.RentalIncome,
          NodifiEnumKindsIncome.Superannuation,
          NodifiEnumKindsIncome.AgePension,
          NodifiEnumKindsIncome.CarerAllowance,
          NodifiEnumKindsIncome.ChildCareBenefit,
          NodifiEnumKindsIncome.DefenceServicePension,
          NodifiEnumKindsIncome.DisabilitySupportPension,
          NodifiEnumKindsIncome.FamilyAllowance,
          NodifiEnumKindsIncome.FamilyTaxBenefit,
          NodifiEnumKindsIncome.Newstart,
          NodifiEnumKindsIncome.OtherBenefits,
          NodifiEnumKindsIncome.ParentingPayments,
          NodifiEnumKindsIncome.WidowsAllowance,
          NodifiEnumKindsIncome.YouthAllowance,
          NodifiEnumKindsIncome.ChildSupport,
          NodifiEnumKindsIncome.IncomeProtectionPayment,
          NodifiEnumKindsIncome.OtherIncome,
          NodifiEnumKindsIncome.WorkersCompensation,
        ],
        kind
      ) && <KeyValue keyText={'Net Monthly Amount'} valueText={netMonthlyAmount} />}
    </LayoutGrid>
  );
};
