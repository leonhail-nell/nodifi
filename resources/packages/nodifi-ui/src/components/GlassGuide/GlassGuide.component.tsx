import { maskitoParseNumber } from '@maskito/kit';
import { Autocomplete, FormLabel, Stack, TextField } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import {
  useGlassesGuideAutoDetails,
  useGlassesGuideKilometerAdjustment,
  useGlassesGuideManufacturers,
  useGlassesGuideModels,
  useGlassesGuideVariants,
  useGlassesGuideVehicleSpec,
  useGlassesGuideYears,
} from '../../hooks';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { GlassGuideCard } from './GlassGuideCard.component';
import { GlassGuidePlaceholder } from './GlassGuidePlaceholder.component';
import { GlassGuideVehicleSelector } from './GlassGuideVehicleSelector.component';

interface GlassGuideProps {
  onSelected?: (vehicle?: App.Data.GlassGuide.AutoDetailsSpecificationData | null) => void;
  onChangeKilometers?: (kilometers: number) => void;
}

export const GlassGuide = ({ onSelected, onChangeKilometers }: GlassGuideProps) => {
  const [actualKilometers, setActualKilometers] = useState<string>('0');
  const [year, setYear] = useState<string | null>(null);
  const [manufacturer, setManufacturer] = useState<App.Data.GlassGuide.ManufacturerData | null>(null);
  const [model, setModel] = useState<App.Data.GlassGuide.ModelData | null>(null);
  const [variant, setVariant] = useState<App.Data.GlassGuide.VariantData | null>(null);
  const [selectedVehicle, setSelectedVehicle] = useState<App.Data.GlassGuide.AutoDetailsData | null>(null);

  // Fetching glass guide data
  const years = useGlassesGuideYears();
  const manufacturers = useGlassesGuideManufacturers(year);
  const models = useGlassesGuideModels(year, manufacturer?.code ?? null);
  const variants = useGlassesGuideVariants(year, manufacturer?.code ?? null, model?.code ?? null);
  const autoDetails = useGlassesGuideAutoDetails(year, manufacturer?.code ?? null, model?.code ?? null, variant?.name);
  const kilometerAdjustment = useGlassesGuideKilometerAdjustment(
    selectedVehicle?.nvic,
    selectedVehicle?.calculatedKilometers ?? 0,
    maskitoParseNumber(actualKilometers) ?? 0
  );
  const vehicleSpecification = useGlassesGuideVehicleSpec(selectedVehicle?.nvic);

  const handleSetYear = useCallback((year: string | null) => {
    setYear(year);
    setManufacturer(null);
    setModel(null);
    setVariant(null);
  }, []);

  const handleSetManufacturer = useCallback((manufacturer: App.Data.GlassGuide.ManufacturerData | null) => {
    setManufacturer(manufacturer);
    setModel(null);
    setVariant(null);
  }, []);

  const handleSetModel = useCallback((model: App.Data.GlassGuide.ModelData | null) => {
    setModel(model);
    setVariant(null);
  }, []);

  const handleSelectVehicle = useCallback((item: App.Data.GlassGuide.AutoDetailsData) => {
    setSelectedVehicle(item);
    setActualKilometers(String(item.calculatedKilometers));
  }, []);

  useEffect(() => {
    if (onChangeKilometers) {
      onChangeKilometers(maskitoParseNumber(actualKilometers) ?? 0);
    }
  }, [actualKilometers, onChangeKilometers]);

  useEffect(() => {
    onSelected?.(vehicleSpecification.data);
  }, [onSelected, vehicleSpecification.data]);

  return (
    <LayoutGrid spacing={4} breakPoints={{ xs: 12, md: 6 }}>
      <Stack display={'flex'} direction={'column'} flex={1}>
        <FieldWrapper
          fieldId="year"
          label="Year"
          renderField={(error) => (
            <Autocomplete
              id="year"
              value={year}
              disabled={!years.isSuccess}
              options={years.data ?? []}
              size={'small'}
              onChange={(_e, option) => handleSetYear(option)}
              isOptionEqualToValue={(option, value) => option === value}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
        <FieldWrapper
          fieldId="manufacturer"
          label="Manufacturer"
          renderField={(error) => (
            <Autocomplete
              id="manufacturer"
              value={manufacturer}
              options={manufacturers.data ?? []}
              disabled={!manufacturers.isSuccess}
              onChange={(_e, option) => handleSetManufacturer(option)}
              getOptionLabel={(option) => option.name}
              size={'small'}
              isOptionEqualToValue={(option, value) => option.code === value.code}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
        <FieldWrapper
          fieldId="model"
          label="Model"
          renderField={(error) => (
            <Autocomplete
              id="model"
              value={model}
              options={models.data ?? []}
              disabled={!models.isSuccess}
              onChange={(_e, option) => handleSetModel(option)}
              getOptionLabel={(option) => option.name}
              size={'small'}
              isOptionEqualToValue={(option, value) => option.code === value.code}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
        <FieldWrapper
          fieldId="variant"
          label="Variant"
          renderField={(error) => (
            <Autocomplete
              id="variant"
              value={variant}
              options={variants.data ?? []}
              disabled={!variants.isSuccess}
              getOptionLabel={(option) => option.name}
              onChange={(_e, option) => setVariant(option)}
              size={'small'}
              isOptionEqualToValue={(option, value) => option.name === value.name}
              renderInput={(params) => <TextField {...params} error={error} />}
            />
          )}
        />
        <FormLabel sx={{ marginBottom: 0.5 }}>Select Vehicle</FormLabel>
        <GlassGuideVehicleSelector
          selectedVehicle={selectedVehicle}
          autoDetails={autoDetails.data}
          handleSelectVehicle={handleSelectVehicle}
        />
      </Stack>
      {selectedVehicle && vehicleSpecification.isSuccess ? (
        <GlassGuideCard
          selectedVehicle={selectedVehicle}
          vehicleSpecification={vehicleSpecification.data}
          actualKilometers={actualKilometers}
          setActualKilometers={setActualKilometers}
          kilometerAdjustment={kilometerAdjustment.data}
          kilometerAdjustmentIsLoading={kilometerAdjustment.isLoading}
        />
      ) : (
        <GlassGuidePlaceholder />
      )}
    </LayoutGrid>
  );
};
