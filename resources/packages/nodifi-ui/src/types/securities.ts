import { TypeOfNodifiEnumKindsPurchase } from './enums';

export type PurchaseParentKind = Extract<
  TypeOfNodifiEnumKindsPurchase,
  '9-2' | '9-3' | '9-15' | '9-22' | '9-24' | '9-25'
>;
