import {
  EnumsQuoteAssetPurchaseType,
  EnumsQuoteAssetType,
  NodifiEnumKindsPurchase,
  TypeOfEnumsQuoteAssetType,
  TypeOfNodifiEnumKindsPurchase,
} from '@/types/enums';

export const assetTypeOptions = [
  {
    label: 'Motor Vehicle',
    value: EnumsQuoteAssetType.MotorVehicle,
  },
  {
    label: 'Leisure Goods',
    value: EnumsQuoteAssetType.LeisureGoods,
  },
  {
    label: 'Heavy Vehicles',
    value: EnumsQuoteAssetType.HeavyVehicles,
  },
  {
    label: 'Agricultural Machinery',
    value: EnumsQuoteAssetType.AgriculturalMachinery,
  },
  {
    label: 'Yellow Goods',
    value: EnumsQuoteAssetType.YellowGoods,
  },
  {
    label: 'Other Equipment',
    value: EnumsQuoteAssetType.OtherEquipment,
  },
];

export const leisureGoodsSubtypeOptions: { label: string; value: TypeOfNodifiEnumKindsPurchase }[] = [
  {
    label: 'Boat (Moored)',
    value: NodifiEnumKindsPurchase.BoatMoared,
  },
  {
    label: 'Boat (Trailered)',
    value: NodifiEnumKindsPurchase.BoatTrailered,
  },
  {
    label: 'Camper Trailer',
    value: NodifiEnumKindsPurchase.CamperTrailer,
  },
  {
    label: 'Caravan',
    value: NodifiEnumKindsPurchase.Caravan,
  },
  {
    label: 'Jetski',
    value: NodifiEnumKindsPurchase.Jetski,
  },
];

export const heavyVehicleSubtypeOptions: { label: string; value: TypeOfNodifiEnumKindsPurchase }[] = [
  {
    label: 'Bus',
    value: NodifiEnumKindsPurchase.Bus,
  },
  {
    label: 'Crane',
    value: NodifiEnumKindsPurchase.Crane,
  },
  {
    label: 'Prime Mover',
    value: NodifiEnumKindsPurchase.PrimeMover,
  },
  {
    label: 'Rigid Truck (> 4.5t)',
    value: NodifiEnumKindsPurchase.RigidTruck45t,
  },
  {
    label: 'Trailer (Truck)',
    value: NodifiEnumKindsPurchase.TrailerTruck,
  },
];

export const otherEquipmentSubtypeOptions: { label: string; value: TypeOfNodifiEnumKindsPurchase }[] = [
  {
    label: 'Computer Hardware',
    value: NodifiEnumKindsPurchase.ComputerHardware,
  },
  {
    label: 'Industrial Plant (Lathes etc.)',
    value: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
  },
  {
    label: 'Material Handling (Fork Lifts etc.)',
    value: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
  },
  {
    label: 'Medical Equipment',
    value: NodifiEnumKindsPurchase.MedicalEquipment,
  },
  {
    label: 'Office Equipment (Copiers etc.)',
    value: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
  },
  {
    label: 'Other (Not Listed)',
    value: NodifiEnumKindsPurchase.OtherNotListed,
  },
];

export const vendorTypeOptions = [
  {
    label: 'Dealer',
    value: EnumsQuoteAssetPurchaseType.Dealer,
  },
  {
    label: 'Private Sale',
    value: EnumsQuoteAssetPurchaseType.PrivateSale,
  },
  {
    label: 'Refinance',
    value: EnumsQuoteAssetPurchaseType.Refinance,
  },
];

export const assetConditionOptions = [
  {
    label: 'New',
    value: 'new',
  },
  {
    label: 'Used',
    value: 'used',
  },
];

export const getAssetSubtypeOptions = (assetType: TypeOfEnumsQuoteAssetType) => {
  if (assetType === 'Leisure Goods') return leisureGoodsSubtypeOptions;
  if (assetType === 'Heavy Vehicles') return heavyVehicleSubtypeOptions;
  if (assetType === 'Other Equipment') return otherEquipmentSubtypeOptions;
  else return [];
};

export const loanTermOptions = [
  { label: '12', value: 12 },
  { label: '24', value: 24 },
  { label: '36', value: 36 },
  { label: '48', value: 48 },
  { label: '60', value: 60 },
  { label: '72', value: 72 },
  { label: '84', value: 84 },
];
