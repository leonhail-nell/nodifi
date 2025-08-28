import { Autocomplete, Button, Stack, TextField } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EquifaxEnumsCollateralClass, EquifaxEnumsSerialNumberType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import {
  EquifaxCollateralClassAircraftOptions,
  EquifaxCollateralClassIntellectualPropertyOptions,
  EquifaxCollateralClassMotorVehicleOptions,
  EquifaxCollateralClassWatercraftOptions,
  EquifaxEnumsCollateralClassOptions,
  EquifaxEnumsSerialNumberTypeOptions,
} from '../../constants';
import { EquifaxPPSRSearchSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface EquifaxPPSRSearchProps {
  onClick?: (formValues: EquifaxPPSRSearchSchemaType) => void;
  onChangeSearchTerm?: (value: string) => void;
}

export const EquifaxPPSRSearch = ({ onClick, onChangeSearchTerm }: EquifaxPPSRSearchProps) => {
  const {
    formState: { errors },
    control,
    handleSubmit,
    register,
    setValue,
    watch,
  } = useFormContext<EquifaxPPSRSearchSchemaType>();

  const collateralClass = watch('collateralClass');

  const hideSerialNumberType = useMemo(
    () =>
      collateralClass === EquifaxEnumsCollateralClass.MotorVehicle ||
      collateralClass === EquifaxEnumsCollateralClass.Watercraft,
    [collateralClass]
  );

  const serialNumberTypeOptions = useMemo(() => {
    switch (collateralClass) {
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
  }, [collateralClass]);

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

  const handleChangeCollateralClass = useCallback(
    (value: string) => {
      if (value === EquifaxEnumsCollateralClass.MotorVehicle) {
        return setValue('numberType', EquifaxEnumsSerialNumberType.Vin);
      }

      if (value === EquifaxEnumsCollateralClass.Watercraft) {
        return setValue('numberType', EquifaxEnumsSerialNumberType.Hin);
      }

      return setValue('numberType', serialNumberTypeOptions.at(0)?.value);
    },
    [setValue, serialNumberTypeOptions]
  );

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: 3 }} alignItems={'flex-end'}>
        {!onClick && (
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
                      handleChangeCollateralClass(data?.value);
                    }}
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
        )}

        {!hideSerialNumberType && (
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
                    value={serialNumberTypeOptions?.find((o) => o.value === value) ?? serialNumberTypeOptions.at(0)}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={serialNumberTypeOptions}
                    renderInput={(params) => (
                      <TextField {...params} error={error} {...field} placeholder="Select" inputRef={ref} />
                    )}
                  />
                )}
              />
            )}
          />
        )}
      </LayoutGrid>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId={'searchTerm'}
          label={t(`serialNumberLabel.${collateralClass}`, { ns: 'equifax' })}
          error={!!errors?.searchTerm}
          errorMessage={errors?.searchTerm?.message}
          renderField={(error) => (
            <TextField
              {...register('searchTerm')}
              onChange={(event) => onChangeSearchTerm?.(event.target.value)}
              error={error}
              id={'searchTerm'}
            />
          )}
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
