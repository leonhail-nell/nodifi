import { Stack } from '@mui/material';
import { ComponentPropsWithoutRef, Dispatch, SetStateAction } from 'react';

export interface GlassGuideCardProps extends ComponentPropsWithoutRef<typeof Stack> {
  selectedVehicle: App.Data.GlassGuide.AutoDetailsData;
  vehicleSpecification: App.Data.GlassGuide.AutoDetailsSpecificationData;
  actualKilometers: string;
  setActualKilometers: Dispatch<SetStateAction<string>>;
  kilometerAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData;
  kilometerAdjustmentIsLoading?: boolean;
  onSelectNvic?: (vehicle: App.Data.GlassGuide.AutoDetailsSpecificationData) => void;
}
