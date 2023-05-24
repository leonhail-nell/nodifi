declare namespace App.Data {
  export type NotificationData = {
    type: App.Enums.NotificationType;
    title: string;
    message: string;
  };
  export type TenantData = {
    id: string;
    name: string;
    domain: string;
    theme: App.Data.TenantThemeData;
  };
  export type TenantThemeData = {
    logo: string;
    primaryColour: string;
    secondaryColour: string;
    tertiaryColour: string;
  };
  export type UserData = {
    id: string;
    name: string;
    username: string;
    email: string;
  };
}
declare namespace App.Data.GlassGuide {
  export type AutoDetailsData = {
    nvic: string;
    model: string;
    name: string;
    rrp: string;
    year: string;
    tradeLow: string;
    trade: string;
    retail: string;
    classCode: string;
    className: string;
    releaseDate: string;
    averageKilometers: number;
    averageKilometersFor: number;
    averageKilometersThen: number;
    calculatedKilometers: number;
  };
  export type AutoDetailsSpecificationData = {
    modelTypeCode: string;
    nvicModel: string;
    manufacturerCode: string;
    familyCode: string;
    variantCode: string;
    seriesCode: string;
    segmentCode: string;
    classCode: string;
    countryCode: string;
    releaseDate: string;
    marketingModelCode: string;
    manufacturerName: string;
    className: string;
    segmentName: string;
    familyName: string;
    variantName: string;
    seriesName: string;
    countryName: string;
    bodyName: string;
    engineConfigName: string;
    ccName: string;
    engineName: string;
    transmissionName: string;
    modelName: string;
    nvic: string;
    rrp: string;
    year: string;
    tradeLow: string;
    trade: string;
    retail: string;
    valveGearName: string;
    numberOfValves: number;
    compressionRatio: string;
    bore: string;
    stroke: string;
    kilowatts: string;
    kilowattsRpm: string;
    torque: string;
    torqueRpm: string;
    fuelName: string;
    capacity: string;
    cityConsumption: string;
    highwayConsumption: string;
    drivenWheelsName: string;
    gearFinalRatio: string;
    wheelRimsFront: string;
    wheelRimsRear: string;
    tyresFront: string;
    tyresRear: string;
    vinLocationName: string;
    vinNumber: string;
    vinCompPlateCode: string;
    numberOfDoors: number;
    height: string;
    length: string;
    width: string;
    groundClearance: string;
    wheelBase: string;
    gcm: string;
    gvm: string;
    kerbWeight: string;
    turningCircle: string;
    trackFront: string;
    trackRear: string;
    towCapacityBraked: string;
    towCapacityUnbraked: string;
    numberOfSeats: number;
    payload: string;
    steeringName: string;
    frontBrakes: string;
    rearBrakes: string;
    frontSuspension: string;
    rearSuspension: string;
    serviceMonths: number;
    serviceKilometers: string;
    co2Emission: string;
    ancapSafetyRating: string;
    overallRating: string;
    greenhouse: string;
    airPollution: string;
    mth: string;
    averageKilometers: number;
    averageKilometersFor: number;
    averageKilometersThen: number;
    calculatedKilometers: number;
  };
  export type GlassGuidePageRequestData = {
    year?: string;
    manufacturer?: string;
    model?: string;
    variant?: string;
    nvic?: string;
  };
  export type KilometersAdjustmentData = {
    adjustmentAmount: number;
    adjustedActual: number;
  };
  export type ManufacturerData = {
    code: string;
    name: string;
  };
  export type ModelData = {
    code: string;
    name: string;
  };
  export type VariantData = {
    name: string;
  };
}
declare namespace App.Enums {
  export type NotificationType = 'success' | 'error' | 'warning' | 'info';
}
