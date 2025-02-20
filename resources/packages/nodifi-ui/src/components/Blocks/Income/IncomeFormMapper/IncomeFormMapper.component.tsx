import { AddIncomeForm, AddPAYGForm, AddRentalIncomeForm, AddSelfEmployedForm } from '@/components';
import { EditIncomeFormSchemaType } from '@/schemas';
import { NodifiEnumKindsIncome } from '@/types/enums';
import { useFormContext } from 'react-hook-form';

export const IncomeFormMapper = ({
  kind,
  applicants = [],
}: {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}) => {
  const { getValues } = useFormContext<EditIncomeFormSchemaType>();

  const situation = getValues('situation');

  switch (kind) {
    case NodifiEnumKindsIncome.SelfEmployed:
      return <AddSelfEmployedForm situation={situation} />;
    case NodifiEnumKindsIncome.PAYGEmployment:
      return <AddPAYGForm situation={situation} />;
    case NodifiEnumKindsIncome.RentalIncome:
      return <AddRentalIncomeForm kind={kind} applicants={applicants} />;
    default:
      return <AddIncomeForm kind={kind} applicants={applicants} />;
  }
};
