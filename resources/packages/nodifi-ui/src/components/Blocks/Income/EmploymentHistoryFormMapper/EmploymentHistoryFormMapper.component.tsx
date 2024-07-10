import { AddEmploymentForm, AddPAYGForm, AddSelfEmployedForm } from '@/components';
import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@/types/enums';

export const EmploymentHistoryFormMapper = ({ kind }: { kind: string }) => {
  switch (kind) {
    case NodifiEnumKindsIncome.SelfEmployed:
      return <AddSelfEmployedForm situation={NodifiEnumValuesIncomeSituation.Previous} />;
    case NodifiEnumKindsIncome.PAYGEmployment:
      return <AddPAYGForm situation={NodifiEnumValuesIncomeSituation.Previous} />;
    default:
      return <AddEmploymentForm kind={kind} />;
  }
};
