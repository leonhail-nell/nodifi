import { AccordionSelector, AccordionSelectorItem } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { SecuritiesTypeSelectorProps, TypeSelectorValue } from './SecuritiesTypeSelector.types';

export const SecuritiesTypeSelector = ({ onSelected }: SecuritiesTypeSelectorProps) => {
  const securityTypes = [
    {
      id: NodifiEnumKindsPurchase.Purchase,
      label: 'Motor Vehicle',
      value: {
        kind: NodifiEnumKindsPurchase.MotorVehicle,
        parentKind: NodifiEnumKindsPurchase.Purchase,
      },
    },
    {
      id: NodifiEnumKindsPurchase.LeisureGoods,
      label: 'Leisure Goods',
      children: [
        {
          id: NodifiEnumKindsPurchase.BoatMoared,
          label: 'Boat Moored',
          value: {
            kind: NodifiEnumKindsPurchase.BoatMoared,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Jetski,
          label: 'Jetski',
          value: {
            kind: NodifiEnumKindsPurchase.Jetski,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.CamperTrailer,
          label: 'Camper Trailer',
          value: {
            kind: NodifiEnumKindsPurchase.CamperTrailer,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.HorseFloat,
          label: 'Horse Float',
          value: {
            kind: NodifiEnumKindsPurchase.HorseFloat,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.LightTrailer,
          label: 'Light Trailer',
          value: {
            kind: NodifiEnumKindsPurchase.LightTrailer,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Caravan,
          label: 'Caravan',
          value: {
            kind: NodifiEnumKindsPurchase.Caravan,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          label: 'Motorbike (Road Registered)',
          value: {
            kind: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Motorhome,
          label: 'Motor Home',
          value: {
            kind: NodifiEnumKindsPurchase.Motorhome,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.TrailBikeUnregistered,
          label: 'Trail Bike (Unregistered)',
          value: {
            kind: NodifiEnumKindsPurchase.TrailBikeUnregistered,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MarineEngine,
          label: 'Marine Engine',
          value: {
            kind: NodifiEnumKindsPurchase.MarineEngine,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
      ],
    },
    {
      id: '9-21',
      label: 'Agricultural Machinery',
      value: {
        kind: NodifiEnumKindsPurchase.AgriculturalMachinery,
        parentKind: '9-21',
      },
    },
    {
      id: NodifiEnumKindsPurchase.HeavyVehicles,
      label: 'Heavy Vehicles',
      children: [
        {
          id: NodifiEnumKindsPurchase.Bus,
          label: 'Bus',
          value: {
            kind: NodifiEnumKindsPurchase.Bus,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.PrimeMover,
          label: 'Prime Mover',
          value: {
            kind: NodifiEnumKindsPurchase.PrimeMover,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.TrailerTruck,
          label: 'Trailer (Truck)',
          value: {
            kind: NodifiEnumKindsPurchase.TrailerTruck,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Crane,
          label: 'Crane',
          value: {
            kind: NodifiEnumKindsPurchase.Crane,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.RigidTruck45t,
          label: 'Road Truck (>4.5t)',
          value: {
            kind: NodifiEnumKindsPurchase.RigidTruck45t,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
      ],
    },
    {
      id: '9-23',
      label: 'Yellow Goods',
      value: {
        kind: NodifiEnumKindsPurchase.YellowGoods,
        parentKind: '9-23',
      },
    },
    {
      id: NodifiEnumKindsPurchase.OtherEquipment,
      label: 'Other Equipment',
      children: [
        {
          id: NodifiEnumKindsPurchase.ComputerHardware,
          label: 'Computer Hardware',
          value: {
            kind: NodifiEnumKindsPurchase.ComputerHardware,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
          label: 'Material Handling (Fork Lifts etc)',
          value: {
            kind: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
          label: 'Office Equipment (Copiers etc)',
          value: {
            kind: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.POSSystems,
          label: 'POS Systems',
          value: {
            kind: NodifiEnumKindsPurchase.POSSystems,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
          label: 'Industrial Plant (Lathes etc)',
          value: {
            kind: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MedicalEquipment,
          label: 'Medical Equipment',
          value: {
            kind: NodifiEnumKindsPurchase.MedicalEquipment,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.SolarEquipment,
          label: 'Solar Equipment',
          value: {
            kind: NodifiEnumKindsPurchase.SolarEquipment,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.OtherNotListed,
          label: 'Other (Not Listed)',
          value: {
            kind: NodifiEnumKindsPurchase.OtherNotListed,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
      ],
    },
  ] as AccordionSelectorItem<TypeSelectorValue>[];

  return <AccordionSelector items={securityTypes} onClick={onSelected} collapsed />;
};
