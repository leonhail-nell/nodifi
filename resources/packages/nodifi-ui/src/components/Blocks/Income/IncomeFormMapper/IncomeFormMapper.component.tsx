import { AddEmploymentForm, AddIncomeForm, AddPAYGForm, AddRentalIncomeForm, AddSelfEmployedForm } from '@/components';
import { NodifiEnumKindsIncome } from '@nodifi/types';

export const IncomeFormMapper = ({
  kind,
  applicants = [],
  isPreviousIncome = false,
}: {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  isPreviousIncome?: boolean;
}) => {
  if (
    isPreviousIncome &&
    kind !== NodifiEnumKindsIncome.PAYGEmployment &&
    kind !== NodifiEnumKindsIncome.SelfEmployed
  ) {
    return <AddEmploymentForm kind={kind} />;
  }

  switch (kind) {
    case NodifiEnumKindsIncome.SelfEmployed:
      return <AddSelfEmployedForm />;
    case NodifiEnumKindsIncome.PAYGEmployment:
      return <AddPAYGForm />;
    case NodifiEnumKindsIncome.RentalIncome:
      return <AddRentalIncomeForm kind={kind} applicants={applicants} />;
    default:
      return <AddIncomeForm kind={kind} />;
  }
};
