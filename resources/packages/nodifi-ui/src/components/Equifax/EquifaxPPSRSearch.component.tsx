import { Autocomplete, Button, Checkbox, Divider, FormControlLabel, Stack, TextField } from '@mui/material';
import { EquifaxEnumsCollateralClass, EquifaxEnumsSearchMethod, EquifaxEnumsSerialNumberType } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import {
  EquifaxCollateralClassAircraftOptions,
  EquifaxCollateralClassIntellectualPropertyOptions,
  EquifaxCollateralClassMotorVehicleOptions,
  EquifaxCollateralClassWatercraftOptions,
  EquifaxEnumsCollateralClassOptions,
  EquifaxEnumsSerialNumberTypeOptions,
  EquifaxPPSRSearchMethodOptions,
} from '../../constants';
import { EquifaxPPSRSearchSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface EquifaxPPSRSearchProps {
  onClick?: (formValues: EquifaxPPSRSearchSchemaType) => void;
}

export const EquifaxPPSRSearch = ({ onClick }: EquifaxPPSRSearchProps) => {
  const {
    formState: { errors },
    control,
    handleSubmit,
    register,
    setValue,
    watch,
  } = useFormContext<EquifaxPPSRSearchSchemaType>();

  const searchMethod = watch('searchMethod');
  const collateralClass = watch('collateralClass');
  const validateVIN = watch('validateVIN');

  const getSerialNumberTypeOptions = useCallback((value: string) => {
    switch (value) {
      case EquifaxEnumsCollateralClass.MotorVehicle:
        return EquifaxCollateralClassMotorVehicleOptions;
      case EquifaxEnumsCollateralClass.Watercraft:
        return EquifaxCollateralClassWatercraftOptions;
      case EquifaxEnumsCollateralClass.AircraftEngine:
      case EquifaxEnumsCollateralClass.Airframe:
      case EquifaxEnumsCollateralClass.Helicopter:
      case EquifaxEnumsCollateralClass.SmallAircraft:
        return EquifaxCollateralClassAircraftOptions;
      case EquifaxEnumsCollateralClass.IntangibleProperty:
      case EquifaxEnumsCollateralClass.Account:
      case EquifaxEnumsCollateralClass.GeneralIntangible:
      case EquifaxEnumsCollateralClass.IntellectualProperty:
      case EquifaxEnumsCollateralClass.CircuitLayout:
      case EquifaxEnumsCollateralClass.Copyright:
      case EquifaxEnumsCollateralClass.Patent:
      case EquifaxEnumsCollateralClass.Design:
      case EquifaxEnumsCollateralClass.TradeMark:
      case EquifaxEnumsCollateralClass.PlantBreedersRight:
        return EquifaxCollateralClassIntellectualPropertyOptions;
      default:
        return EquifaxEnumsSerialNumberTypeOptions;
    }
  }, []);

  const getSerialNumberTypeDefault = useCallback(
    (value: string) => getSerialNumberTypeOptions(value)[0],
    [getSerialNumberTypeOptions]
  );

  const handleRunReport = useCallback(() => {
    handleSubmit(
      (values) => {
        onClick?.(values);
      },
      (error) => {
        console.error('Error', error);
      }
    )();
  }, [handleSubmit, onClick]);

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: 3 }}>
        <FieldWrapper
          fieldId="searchMethod"
          label="Search Method"
          error={!!errors?.searchMethod}
          errorMessage={errors?.searchMethod?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="searchMethod"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'searchMethod'}
                  onChange={(_, data) => onChange(data?.value)}
                  disableClearable
                  value={EquifaxPPSRSearchMethodOptions.find((o) => o.value === value)}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxPPSRSearchMethodOptions}
                  renderInput={(params) => (
                    <TextField {...params} error={error} {...field} placeholder="Select" inputRef={ref} />
                  )}
                />
              )}
            />
          )}
        />
      </LayoutGrid>

      <Divider />

      {searchMethod === EquifaxEnumsSearchMethod.SerialNumber && (
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: 3 }} alignItems={'flex-end'}>
          <FieldWrapper
            fieldId="collateralClass"
            label="Collateral Class"
            error={!!errors?.collateralClass}
            errorMessage={errors?.collateralClass?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="collateralClass"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'collateralClass'}
                    onChange={(_, data) => {
                      onChange(data?.value);
                      setValue('numberType', getSerialNumberTypeDefault(value)?.value, {
                        shouldValidate: true,
                      });
                    }}
                    disabled={!!onClick}
                    disableClearable
                    value={EquifaxEnumsCollateralClassOptions.find((o) => o.value === value)}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={EquifaxEnumsCollateralClassOptions}
                    renderInput={(params) => (
                      <TextField {...params} error={error} {...field} placeholder="Select" inputRef={ref} />
                    )}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            fieldId="numberType"
            label="Serial Number Type"
            error={!!errors?.numberType}
            errorMessage={errors?.numberType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="numberType"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'numberType'}
                    onChange={(_, data) => onChange(data?.value)}
                    disableClearable
                    value={
                      getSerialNumberTypeOptions(collateralClass).find((o) => o.value === value) ??
                      getSerialNumberTypeDefault(collateralClass)
                    }
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={getSerialNumberTypeOptions(collateralClass)}
                    renderInput={(params) => (
                      <TextField {...params} error={error} {...field} placeholder="Select" inputRef={ref} />
                    )}
                  />
                )}
              />
            )}
          />

          {getSerialNumberTypeDefault(collateralClass)?.value === EquifaxEnumsSerialNumberType.Vin && (
            <FieldWrapper
              fieldId={'validateVIN'}
              label={''}
              fullWidth
              error={!!errors?.validateVIN}
              errorMessage={errors?.validateVIN?.message}
              renderField={() => (
                <Controller
                  name={`validateVIN`}
                  control={control}
                  render={({ field: { onChange, ...field } }) => (
                    <FormControlLabel
                      label={'Validate VIN'}
                      control={
                        <Checkbox {...field} checked={validateVIN} value={true} onChange={(_e, d) => onChange(d)} />
                      }
                    />
                  )}
                />
              )}
            />
          )}
        </LayoutGrid>
      )}

      <LayoutGrid spacing={2} breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId={'searchTerm'}
          label={searchMethod === EquifaxEnumsSearchMethod.SerialNumber ? 'Serial Number' : 'Registration Number'}
          error={!!errors?.searchTerm}
          errorMessage={errors?.searchTerm?.message}
          renderField={(error) => <TextField {...register('searchTerm')} error={error} id={'searchTerm'} />}
        />
      </LayoutGrid>

      {onClick && (
        <Stack direction={'row'} justifyContent={'flex-end'}>
          <Button variant={'contained'} onClick={handleRunReport}>
            Run Report
          </Button>
        </Stack>
      )}
    </Stack>
  );
};
