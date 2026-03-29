import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase, TypeOfNodifiEnumKindsPurchase } from '@nodifi/types';
import { PurchaseParentKind } from '../../types';
import { AccordionSelector, AccordionSelectorItem } from '../common/AccordionSelector/AccordionSelector.component';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface SecuritiesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}

export const SecuritiesTypeSelector = ({ onSelected }: SecuritiesTypeSelectorProps) => {
  const securityTypes = [
    {
      id: NodifiEnumKindsPurchase.Purchase,
      label: t(`kinds:${NodifiEnumKindsPurchase.MotorVehicle}`),
      value: {
        kind: NodifiEnumKindsPurchase.MotorVehicle,
        parentKind: NodifiEnumKindsPurchase.Purchase,
      },
    },
    {
      id: NodifiEnumKindsPurchase.LeisureGoods,
      label: t(`kinds:${NodifiEnumKindsPurchase.LeisureGoods}`),
      children: [
        {
          id: NodifiEnumKindsPurchase.BoatMoared,
          label: t(`kinds:${NodifiEnumKindsPurchase.BoatMoared}`),
          value: {
            kind: NodifiEnumKindsPurchase.BoatMoared,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.BoatTrailered,
          label: t(`kinds:${NodifiEnumKindsPurchase.BoatTrailered}`),
          value: {
            kind: NodifiEnumKindsPurchase.BoatTrailered,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Jetski,
          label: t(`kinds:${NodifiEnumKindsPurchase.Jetski}`),
          value: {
            kind: NodifiEnumKindsPurchase.Jetski,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.CamperTrailer,
          label: t(`kinds:${NodifiEnumKindsPurchase.CamperTrailer}`),
          value: {
            kind: NodifiEnumKindsPurchase.CamperTrailer,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.HorseFloat,
          label: t(`kinds:${NodifiEnumKindsPurchase.HorseFloat}`),
          value: {
            kind: NodifiEnumKindsPurchase.HorseFloat,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.LightTrailer,
          label: t(`kinds:${NodifiEnumKindsPurchase.LightTrailer}`),
          value: {
            kind: NodifiEnumKindsPurchase.LightTrailer,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Caravan,
          label: t(`kinds:${NodifiEnumKindsPurchase.Caravan}`),
          value: {
            kind: NodifiEnumKindsPurchase.Caravan,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          label: t(`kinds:${NodifiEnumKindsPurchase.MotorbikeRoadRegistered}`),
          value: {
            kind: NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Motorhome,
          label: t(`kinds:${NodifiEnumKindsPurchase.Motorhome}`),
          value: {
            kind: NodifiEnumKindsPurchase.Motorhome,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.TrailBikeUnregistered,
          label: t(`kinds:${NodifiEnumKindsPurchase.TrailBikeUnregistered}`),
          value: {
            kind: NodifiEnumKindsPurchase.TrailBikeUnregistered,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MarineEngine,
          label: t(`kinds:${NodifiEnumKindsPurchase.MarineEngine}`),
          value: {
            kind: NodifiEnumKindsPurchase.MarineEngine,
            parentKind: NodifiEnumKindsPurchase.LeisureGoods,
          },
        },
      ],
    },
    {
      id: '9-21',
      label: t(`kinds:${NodifiEnumKindsPurchase.AgriculturalMachinery}`),
      value: {
        kind: NodifiEnumKindsPurchase.AgriculturalMachinery,
        parentKind: '9-21',
      },
    },
    {
      id: NodifiEnumKindsPurchase.HeavyVehicles,
      label: t(`kinds:${NodifiEnumKindsPurchase.HeavyVehicles}`),
      children: [
        {
          id: NodifiEnumKindsPurchase.Bus,
          label: t(`kinds:${NodifiEnumKindsPurchase.Bus}`),
          value: {
            kind: NodifiEnumKindsPurchase.Bus,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.PrimeMover,
          label: t(`kinds:${NodifiEnumKindsPurchase.PrimeMover}`),
          value: {
            kind: NodifiEnumKindsPurchase.PrimeMover,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.TrailerTruck,
          label: t(`kinds:${NodifiEnumKindsPurchase.TrailerTruck}`),
          value: {
            kind: NodifiEnumKindsPurchase.TrailerTruck,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.Crane,
          label: t(`kinds:${NodifiEnumKindsPurchase.Crane}`),
          value: {
            kind: NodifiEnumKindsPurchase.Crane,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
        {
          id: NodifiEnumKindsPurchase.RigidTruck45t,
          label: t(`kinds:${NodifiEnumKindsPurchase.RigidTruck45t}`),
          value: {
            kind: NodifiEnumKindsPurchase.RigidTruck45t,
            parentKind: NodifiEnumKindsPurchase.HeavyVehicles,
          },
        },
      ],
    },
    {
      id: '9-23',
      label: t(`kinds:${NodifiEnumKindsPurchase.YellowGoods}`),
      value: {
        kind: NodifiEnumKindsPurchase.YellowGoods,
        parentKind: '9-23',
      },
    },
    {
      id: NodifiEnumKindsPurchase.OtherEquipment,
      label: t(`kinds:${NodifiEnumKindsPurchase.OtherEquipment}`),
      children: [
        {
          id: NodifiEnumKindsPurchase.ComputerHardware,
          label: t(`kinds:${NodifiEnumKindsPurchase.ComputerHardware}`),
          value: {
            kind: NodifiEnumKindsPurchase.ComputerHardware,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
          label: t(`kinds:${NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc}`),
          value: {
            kind: NodifiEnumKindsPurchase.MaterialHandlingForkLiftsEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
          label: t(`kinds:${NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc}`),
          value: {
            kind: NodifiEnumKindsPurchase.OfficeEquipmentCopiersEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.POSSystems,
          label: t(`kinds:${NodifiEnumKindsPurchase.POSSystems}`),
          value: {
            kind: NodifiEnumKindsPurchase.POSSystems,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
          label: t(`kinds:${NodifiEnumKindsPurchase.IndustrialPlantLathesEtc}`),
          value: {
            kind: NodifiEnumKindsPurchase.IndustrialPlantLathesEtc,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.MedicalEquipment,
          label: t(`kinds:${NodifiEnumKindsPurchase.MedicalEquipment}`),
          value: {
            kind: NodifiEnumKindsPurchase.MedicalEquipment,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.SolarEquipment,
          label: t(`kinds:${NodifiEnumKindsPurchase.SolarEquipment}`),
          value: {
            kind: NodifiEnumKindsPurchase.SolarEquipment,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
        {
          id: NodifiEnumKindsPurchase.OtherNotListed,
          label: t(`kinds:${NodifiEnumKindsPurchase.OtherNotListed}`),
          value: {
            kind: NodifiEnumKindsPurchase.OtherNotListed,
            parentKind: NodifiEnumKindsPurchase.OtherEquipment,
          },
        },
      ],
    },
    {
      id: NodifiEnumKindsPurchase.RealEstateEstablished,
      label: 'Real Estate - Commercial',
      value: {
        kind: NodifiEnumKindsPurchase.CommercialInvestment,
        parentKind: NodifiEnumKindsPurchase.RealEstateEstablished,
      },
    },
  ] as AccordionSelectorItem<TypeSelectorValue>[];

  return <AccordionSelector items={securityTypes} onClick={onSelected} collapsed />;
};
