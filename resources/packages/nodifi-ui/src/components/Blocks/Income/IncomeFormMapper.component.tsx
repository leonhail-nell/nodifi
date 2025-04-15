import { NodifiEnumKindsIncome } from '@nodifi/types';
import { AddEmploymentForm } from './AddEmploymentForm.component';
import { AddIncomeForm } from './AddIncomeForm.component';
import { AddPAYGForm } from './AddPAYGForm.component';
import { AddRentalIncomeForm } from './AddRentalIncomeForm.component';
import { AddSelfEmployedForm } from './AddSelfEmployedForm.component';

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
