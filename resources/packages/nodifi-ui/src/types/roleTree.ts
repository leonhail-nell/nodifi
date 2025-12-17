import { TypeOfEnablementEnumsIndividualDetailsStatus } from '@nodifi/types';
import { RoleTreeListViewVariant } from '../constants';

export type KeyOfRoleTreeListViewVariantTypes = keyof typeof RoleTreeListViewVariant;
export type TypeOfRoleTreeListViewVariant = (typeof RoleTreeListViewVariant)[KeyOfRoleTreeListViewVariantTypes];

export type NodeData = {
  nodeId: string;
  kindName: string;
  kindId: string;
  partKindName?: string;
  partKindId?: string;
  entityName?: string;
  abn?: string;
  acn?: string;
  mobileNumber?: string;
  email?: string;
  privacyStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  factFindStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  brokerAcknowledgementStatus?: TypeOfEnablementEnumsIndividualDetailsStatus;
  meta?: App.Data.PartMetaData;
};

export type PartData = {
  id: string;
  name: string;
  type: 'primary-entity' | 'spv';
  kind: App.Data.KindData;
  entity: PersonData;
  children?: Omit<PartData, 'name' | 'type'>[];
  meta: {
    purpose: string;
    consolidatedGroupName: string;
  };
};

export type PersonData = {
  id: string;
  kind: App.Data.KindData;
};
