import {
  AdditionalPackageRow,
  BaseSalaryWageDetailsRow,
  BusinessDetailsRow,
  BusinessIncomeSituationRow,
  IncomeAmountAndPeriodRow,
  IncomeSituationRow,
  OnProbationRow,
  OtherBenefitsRow,
  RentalIncomeRow,
  SelfEmployedRow,
} from '@/components';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Stack } from '@mui/material';

type IncomeTableCardProps = {
  kind: string;
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
};

export const IncomeTableDetails = ({ kind, situation }: IncomeTableCardProps) => {
  return (
    <Stack spacing={2} padding={3}>
      {itemExists([NodifiEnumKindsIncome.BusinessIncome], kind) ? (
        <BusinessIncomeSituationRow />
      ) : (
        <IncomeSituationRow kind={kind} />
      )}

      {itemExists(
        [
          NodifiEnumKindsIncome.CompanyDirector,
          NodifiEnumKindsIncome.PAYGEmployment,
          NodifiEnumKindsIncome.SelfEmployed,
        ],
        kind
      ) && <BusinessDetailsRow kind={kind} />}

      {itemExists([NodifiEnumKindsIncome.SelfEmployed], kind) && <SelfEmployedRow />}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) && <RentalIncomeRow />}

      {situation === NodifiEnumValuesIncomeSituation.Current &&
        itemDoesNotExist(
          [
            NodifiEnumKindsIncome.SelfEmployed,
            NodifiEnumKindsIncome.BusinessIncome,
            NodifiEnumKindsIncome.NoIncome,
            NodifiEnumKindsIncome.CompanyDirector,
          ],
          kind
        ) && <IncomeAmountAndPeriodRow />}

      {itemExists([NodifiEnumKindsIncome.OtherBenefits], kind) && <OtherBenefitsRow />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && <OnProbationRow />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) &&
        situation === NodifiEnumValuesIncomeSituation.Current && <BaseSalaryWageDetailsRow kind={kind} />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && NodifiEnumValuesIncomeSituation.Current && (
        <AdditionalPackageRow />
      )}
    </Stack>
  );
};
