import { NodifiEnumKindsPart, TypeOfCrmEnumsEntityType, TypeOfNodifiEnumKindsPart } from '@nodifi/types';
import { EntityStructureListViewVariant } from '../constants';

export type KeyOfEntityStructureListViewVariant = keyof typeof EntityStructureListViewVariant;
export type TypeOfEntityStructureListViewVariant =
  (typeof EntityStructureListViewVariant)[KeyOfEntityStructureListViewVariant];

export type EntityStructurePartKind =
  | typeof NodifiEnumKindsPart.Applicant
  | typeof NodifiEnumKindsPart.BeneficialOwner
  | typeof NodifiEnumKindsPart.Director
  | typeof NodifiEnumKindsPart.Guarantor
  | typeof NodifiEnumKindsPart.Partner
  | typeof NodifiEnumKindsPart.Trustee
  | typeof NodifiEnumKindsPart.SpecialPurposeVehicle;

export type EntityStructureNodeData = {
  nodeId: string;
  edgeId: string;
  entityType: TypeOfCrmEnumsEntityType;
  title: string;
  titleSuffix?: string;
  titlePrefix?: string;
  subtitles: string[];
};

export type EntityStructureNodeMenuData = {
  label: string;
  type: TypeOfCrmEnumsEntityType;
  kind: TypeOfNodifiEnumKindsPart;
};
