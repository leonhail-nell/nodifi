import { NodifiEnumKindsPart, NodifiEnumKindsPerson } from '@nodifi/types';

export function getNodeTitle(structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData) {
  if (structure.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle) {
    return (
      structure.meta.purpose ||
      (structure.entity.kind.id === NodifiEnumKindsPerson.Individual ? 'Individual' : 'Special Purpose Vehicle')
    );
  }

  if (structure.kind.id === NodifiEnumKindsPart.Guarantor) {
    return structure.meta.purpose || 'Guarantor';
  }

  return 'Primary Entity';
}
