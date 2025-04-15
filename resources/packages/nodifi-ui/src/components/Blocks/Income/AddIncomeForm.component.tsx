import { Stack } from '@mui/material';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { useFormContext, useWatch } from 'react-hook-form';
import { EditIncomeFormSchemaType } from '../../../schemas';
import { itemExists } from '../../../utils';
import { IndividualIncomeDetails } from './IndividualIncomeDetails.component';
import { IndividualIncomeOverview } from './IndividualIncomeOverview.component';

type AddIncomeFormProps = {
  kind: string;
};

export const AddIncomeForm = ({ kind }: AddIncomeFormProps) => {
  const { control, register } = useFormContext<EditIncomeFormSchemaType>();
  const situation = useWatch({ control, name: 'situation' });

  return (
    <Stack spacing={2}>
      <IndividualIncomeOverview kind={kind} control={control} register={register} />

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
      ) &&
        situation !== NodifiEnumValuesIncomeSituation.Previous && (
          <IndividualIncomeDetails kind={kind} control={control} register={register} />
        )}
    </Stack>
  );
};
