import { EnumsLeadsBestTimeToContact, EnumsLeadsPurpose, EnumsProductType } from '@nodifi/types';

export const leadPurposeOptions = [
  {
    label: EnumsLeadsPurpose.Unsecured,
    value: EnumsLeadsPurpose.Unsecured,
  },
  {
    label: EnumsLeadsPurpose.AgriculturalMachinery,
    value: EnumsLeadsPurpose.AgriculturalMachinery,
  },
  {
    label: EnumsLeadsPurpose.Bus,
    value: EnumsLeadsPurpose.Bus,
  },
  {
    label: EnumsLeadsPurpose.CamperTrailer,
    value: EnumsLeadsPurpose.CamperTrailer,
  },
  {
    label: EnumsLeadsPurpose.Caravan,
    value: EnumsLeadsPurpose.Caravan,
  },
  {
    label: EnumsLeadsPurpose.ComputerHardware,
    value: EnumsLeadsPurpose.ComputerHardware,
  },
  {
    label: EnumsLeadsPurpose.Crane,
    value: EnumsLeadsPurpose.Crane,
  },
  {
    label: EnumsLeadsPurpose.HorseFloat,
    value: EnumsLeadsPurpose.HorseFloat,
  },
  {
    label: EnumsLeadsPurpose.IndustrialPlantLathesEtc,
    value: EnumsLeadsPurpose.IndustrialPlantLathesEtc,
  },
  {
    label: EnumsLeadsPurpose.Jetski,
    value: EnumsLeadsPurpose.Jetski,
  },
  {
    label: EnumsLeadsPurpose.LightTrailer,
    value: EnumsLeadsPurpose.LightTrailer,
  },
  {
    label: EnumsLeadsPurpose.MarineEngine,
    value: EnumsLeadsPurpose.MarineEngine,
  },
  {
    label: EnumsLeadsPurpose.MaterialHandlingForkLiftsEtc,
    value: EnumsLeadsPurpose.MaterialHandlingForkLiftsEtc,
  },
  {
    label: EnumsLeadsPurpose.MedicalEquipment,
    value: EnumsLeadsPurpose.MedicalEquipment,
  },
  {
    label: EnumsLeadsPurpose.MooredBoat,
    value: EnumsLeadsPurpose.MooredBoat,
  },
  {
    label: EnumsLeadsPurpose.MotorbikeRoadRegistered,
    value: EnumsLeadsPurpose.MotorbikeRoadRegistered,
  },
  {
    label: EnumsLeadsPurpose.MotorHome,
    value: EnumsLeadsPurpose.MotorHome,
  },
  {
    label: EnumsLeadsPurpose.MotorVehicle,
    value: EnumsLeadsPurpose.MotorVehicle,
  },
  {
    label: EnumsLeadsPurpose.OfficeEquipment,
    value: EnumsLeadsPurpose.OfficeEquipment,
  },
  {
    label: EnumsLeadsPurpose.OtherNotListed,
    value: EnumsLeadsPurpose.OtherNotListed,
  },
  {
    label: EnumsLeadsPurpose.PosSystems,
    value: EnumsLeadsPurpose.PosSystems,
  },
  {
    label: EnumsLeadsPurpose.PrimeMover,
    value: EnumsLeadsPurpose.PrimeMover,
  },
  {
    label: EnumsLeadsPurpose.RoadTruck,
    value: EnumsLeadsPurpose.RoadTruck,
  },
  {
    label: EnumsLeadsPurpose.SolarEquipment,
    value: EnumsLeadsPurpose.SolarEquipment,
  },
  {
    label: EnumsLeadsPurpose.TrailBikeUnregistered,
    value: EnumsLeadsPurpose.TrailBikeUnregistered,
  },
  {
    label: EnumsLeadsPurpose.TrailerTruck,
    value: EnumsLeadsPurpose.TrailerTruck,
  },
  {
    label: EnumsLeadsPurpose.Other,
    value: EnumsLeadsPurpose.Other,
  },
] as const;

export const bestTimeToContactOptions = [
  {
    label: EnumsLeadsBestTimeToContact.Morning,
    value: EnumsLeadsBestTimeToContact.Morning,
  },
  {
    label: EnumsLeadsBestTimeToContact.Lunchtime,
    value: EnumsLeadsBestTimeToContact.Lunchtime,
  },
  {
    label: EnumsLeadsBestTimeToContact.Afternoon,
    value: EnumsLeadsBestTimeToContact.Afternoon,
  },
  {
    label: EnumsLeadsBestTimeToContact.Evening,
    value: EnumsLeadsBestTimeToContact.Evening,
  },
  {
    label: EnumsLeadsBestTimeToContact.Other,
    value: EnumsLeadsBestTimeToContact.Other,
  },
] as const;

export const loanTypeOptions = [
  {
    label: EnumsProductType.Secured,
    value: EnumsProductType.Secured,
  },
  {
    label: EnumsProductType.Unsecured,
    value: EnumsProductType.Unsecured,
  },
] as const;
