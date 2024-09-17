import { AddIncomeForm, AddPAYGForm, AddRentalIncomeForm, AddSelfEmployedForm } from '@/components';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';

export const IncomeFormMapper = ({
  kind,
  applicants = [],
}: {
  kind: string;
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}) => {
  switch (kind) {
    case NodifiEnumKindsIncome.SelfEmployed:
      return <AddSelfEmployedForm situation={NodifiEnumValuesIncomeSituation.Current} />;
    case NodifiEnumKindsIncome.PAYGEmployment:
      return <AddPAYGForm situation={NodifiEnumValuesIncomeSituation.Current} />;
    case NodifiEnumKindsIncome.RentalIncome:
      return <AddRentalIncomeForm kind={kind} applicants={applicants} />;
    default:
      return <AddIncomeForm kind={kind} applicants={applicants} />;
  }
};
