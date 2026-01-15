import { TypeOfCrmEnumEntityType, TypeOfNodifiEnumKindsPart } from '@nodifi/types';

export type EntityStructureNodeData = {
  nodeId: string;
  edgeId: string;
  entityType: TypeOfCrmEnumEntityType;
  title: string;
  titleSuffix?: string;
  titlePrefix?: string;
  subtitles: string[];
};

export type EntityStructureNodeMenuData = {
  label: string;
  type: TypeOfCrmEnumEntityType;
  kind: TypeOfNodifiEnumKindsPart;
};
