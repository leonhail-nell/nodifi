export type NodeData = {
  nodeId: string;
  kindName: string;
  kindId: string;
  partKindName: string;
  partKindId: string;
  entityName?: string;
  abn?: string;
  acn?: string;
  mobileNumber?: string;
  email?: string;
};

export type PartData = {
  id: string;
  name: string;
  type: 'primary-borrower' | 'spv';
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
