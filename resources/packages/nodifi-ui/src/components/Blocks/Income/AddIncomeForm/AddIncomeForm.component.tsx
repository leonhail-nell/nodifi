import {
  IncomeSplit,
  IndividualIncomeAdditionalPackage,
  IndividualIncomeBaseSalary,
  IndividualIncomeBusinessDetails,
  IndividualIncomeDetails,
  IndividualIncomeEmployerDetails,
  IndividualIncomeOverview,
  IndividualIncomePropertyAddress,
  IndividualIncomeRentalAssetDetails,
} from '@/components';
import {
  NodifiEnumKindsIncome,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumValuesIncomeSituation,
} from '@/types/enums';
import { itemExists } from '@/utils';
import { Stack } from '@mui/material';

type IncomeFormProps = {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  isApplicantAndHasNonBorrowingSpouse?: boolean;
  situation: Extract<TypeOfNodifiEnumValuesIncomeSituation, 'Current' | 'Previous'>;
};

export const AddIncomeForm = ({
  applicants,
  kind,
  situation,
  isApplicantAndHasNonBorrowingSpouse = false,
}: IncomeFormProps) => {
  return (
    <Stack spacing={2}>
      <IndividualIncomeOverview kind={kind} situation={situation} />

      {situation === NodifiEnumValuesIncomeSituation.Current &&
        itemExists(
          [
            NodifiEnumKindsIncome.OtherIncome,
            NodifiEnumKindsIncome.WorkersCompensation,
            NodifiEnumKindsIncome.IncomeProtectionPayment,
            NodifiEnumKindsIncome.OtherBenefits,
            NodifiEnumKindsIncome.OtherInvestment,
            NodifiEnumKindsIncome.NoIncome,
            NodifiEnumKindsIncome.RentalIncome,
          ],
          kind
        ) && <IndividualIncomeDetails kind={kind} situation={situation} />}

      {itemExists([NodifiEnumKindsIncome.SelfEmployed], kind) && (
        <IndividualIncomeBusinessDetails situation={situation} />
      )}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
        <IndividualIncomeEmployerDetails situation={situation} />
      )}

      {itemExists([NodifiEnumKindsIncome.SelfEmployed, NodifiEnumKindsIncome.PAYGEmployment], kind) &&
        situation === NodifiEnumValuesIncomeSituation.Current && <IndividualIncomeBaseSalary kind={kind} />}

      {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) &&
        situation === NodifiEnumValuesIncomeSituation.Current && <IndividualIncomeAdditionalPackage />}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) && <IndividualIncomePropertyAddress />}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) &&
        isApplicantAndHasNonBorrowingSpouse &&
        situation === NodifiEnumValuesIncomeSituation.Current && <IncomeSplit />}

      {itemExists([NodifiEnumKindsIncome.RentalIncome], kind) &&
        situation === NodifiEnumValuesIncomeSituation.Current && (
          <IndividualIncomeRentalAssetDetails applicants={applicants} />
        )}
    </Stack>
  );
};
