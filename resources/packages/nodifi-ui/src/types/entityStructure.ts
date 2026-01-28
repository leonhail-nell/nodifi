import { TypeOfCrmEnumEntityType, TypeOfNodifiEnumKindsPart } from '@nodifi/types';
import { EntityStructureListViewVariant } from '../constants';

export type KeyOfEntityStructureListViewVariant = keyof typeof EntityStructureListViewVariant;
export type TypeOfEntityStructureListViewVariant =
  (typeof EntityStructureListViewVariant)[KeyOfEntityStructureListViewVariant];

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
