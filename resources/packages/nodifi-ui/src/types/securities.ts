import { TypeOfNodifiEnumKindsPurchase } from '@nodifi/types';

export type PurchaseParentKind = Extract<
  TypeOfNodifiEnumKindsPurchase,
  '9-1' | '9-3' | '9-15' | '9-21' | '9-23' | '9-25' | '9-34'
>;
