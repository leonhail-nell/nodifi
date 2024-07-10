import { IndividualIncomeDetails, IndividualIncomeOverview } from '@/components';
import { NodifiEnumKindsIncome } from '@/types/enums';
import { itemExists } from '@/utils';
import { Stack } from '@mui/material';

type IncomeFormProps = {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  isApplicantAndHasNonBorrowingSpouse?: boolean;
};

export const AddIncomeForm = ({ kind }: IncomeFormProps) => {
  return (
    <Stack spacing={2}>
      <IndividualIncomeOverview kind={kind} />

      {itemExists(
        [
          NodifiEnumKindsIncome.OtherIncome,
          NodifiEnumKindsIncome.WorkersCompensation,
          NodifiEnumKindsIncome.IncomeProtectionPayment,
          NodifiEnumKindsIncome.OtherBenefits,
          NodifiEnumKindsIncome.OtherInvestment,
          NodifiEnumKindsIncome.NoIncome,
          NodifiEnumKindsIncome.RentalIncome,
          NodifiEnumKindsIncome.PrivatePension,
          NodifiEnumKindsIncome.Superannuation,
          NodifiEnumKindsIncome.AgePension,
          NodifiEnumKindsIncome.CarerAllowance,
          NodifiEnumKindsIncome.ChildCareBenefit,
          NodifiEnumKindsIncome.DefenceServicePension,
          NodifiEnumKindsIncome.FamilyAllowance,
          NodifiEnumKindsIncome.FamilyTaxBenefit,
          NodifiEnumKindsIncome.Newstart,
          NodifiEnumKindsIncome.ParentingPayments,
          NodifiEnumKindsIncome.WidowsAllowance,
          NodifiEnumKindsIncome.YouthAllowance,
          NodifiEnumKindsIncome.ChildSupport,
          NodifiEnumKindsIncome.Dividends,
          NodifiEnumKindsIncome.DisabilitySupportPension,
        ],
        kind
      ) && <IndividualIncomeDetails kind={kind} />}
    </Stack>
  );
};
