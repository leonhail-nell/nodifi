import { Autocomplete, TextField } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { itemDoesNotExist, itemExists } from '@nodifi/utils';
import { add } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';
import {
  fuelTypeOptions,
  maxHoursValue,
  maxOdometerValue,
  stateOptions,
  transmissionOptions,
} from '../../../constants';
import { SecuritiesEditFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';
import { MonthYearField } from '../../Forms/MonthYearField.component';

export const LeisureGoods = (props: { kind?: string }) => {
  const { kind } = props;
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<SecuritiesEditFormSchemaType>();

  return (
    <LayoutGrid columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId={'vin'}
          label={'VIN'}
          error={!!errors.additionalInformation?.vin}
          errorMessage={errors.additionalInformation?.vin?.message}
          renderField={(error) => <TextField id={'vin'} error={error} {...register('additionalInformation.vin')} />}
        />
      )}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], kind) && (
        <FieldWrapper
          fieldId={'serialNumber'}
          label={'Serial Number'}
          error={!!errors.additionalInformation?.serialNumber}
          errorMessage={errors.additionalInformation?.serialNumber?.message}
          renderField={(error) => (
            <TextField id={'serialNumber'} error={error} {...register('additionalInformation.serialNumber')} />
          )}
        />
      )}

      {itemExists(
        [NodifiEnumKindsPurchase.BoatMoared, NodifiEnumKindsPurchase.BoatTrailered, NodifiEnumKindsPurchase.Jetski],
        kind
      ) && (
        <FieldWrapper
          fieldId={'hin'}
          label={'HIN'}
          error={!!errors.additionalInformation?.hin}
          errorMessage={errors.additionalInformation?.hin?.message}
          renderField={(error) => <TextField id={'hin'} error={error} {...register('additionalInformation.hin')} />}
        />
      )}

      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.CamperTrailer,
          NodifiEnumKindsPurchase.Caravan,
          NodifiEnumKindsPurchase.HorseFloat,
          NodifiEnumKindsPurchase.LightTrailer,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId={'engineNumber'}
          label={'Engine Number'}
          error={!!errors.additionalInformation?.engineNumber}
          errorMessage={errors.additionalInformation?.engineNumber?.message}
          renderField={(error) => (
            <TextField id={'engineNumber'} error={error} {...register('additionalInformation.engineNumber')} />
          )}
        />
      )}

      {itemDoesNotExist(
        [NodifiEnumKindsPurchase.MarineEngine, NodifiEnumKindsPurchase.TrailBikeUnregistered],
        kind
      ) && (
        <FieldWrapper
          fieldId={'registrationNumber'}
          label={'Registration Number'}
          error={!!errors.additionalInformation?.registrationNumber}
          errorMessage={errors.additionalInformation?.registrationNumber?.message}
          renderField={(error) => (
            <TextField
              id={'registrationNumber'}
              error={error}
              {...register('additionalInformation.registrationNumber')}
            />
          )}
        />
      )}

      {itemDoesNotExist(
        [NodifiEnumKindsPurchase.MarineEngine, NodifiEnumKindsPurchase.TrailBikeUnregistered],
        kind
      ) && (
        <FieldWrapper
          fieldId="registrationState"
          label="Registration State"
          error={!!errors.additionalInformation?.registrationState}
          errorMessage={errors.additionalInformation?.registrationState?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="additionalInformation.registrationState"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="registrationState"
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={stateOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={stateOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      )}

      <FieldWrapper
        fieldId={'buildDate'}
        label={'Build Date'}
        error={!!errors.additionalInformation?.buildDate}
        errorMessage={errors.additionalInformation?.buildDate?.message}
        renderField={(error) => (
          <MonthYearField
            id={'buildDate'}
            name={'additionalInformation.buildDate'}
            control={control}
            error={error}
            maxDate={add(new Date(), { years: 1 })}
          />
        )}
      />
      <FieldWrapper
        fieldId={'complianceDate'}
        label={'Compliance Date'}
        error={!!errors.additionalInformation?.complianceDate}
        errorMessage={errors.additionalInformation?.complianceDate?.message}
        renderField={(error) => (
          <MonthYearField
            id={'complianceDate'}
            name={'additionalInformation.complianceDate'}
            control={control}
            error={error}
            maxDate={add(new Date(), { years: 1 })}
          />
        )}
      />

      {itemExists(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.CamperTrailer,
          NodifiEnumKindsPurchase.Caravan,
          NodifiEnumKindsPurchase.HorseFloat,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.LightTrailer,
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.Motorhome,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId={'colour'}
          label={'Colour'}
          error={!!errors.additionalInformation?.colour}
          errorMessage={errors.additionalInformation?.colour?.message}
          renderField={(error) => (
            <TextField id={'colour'} error={error} {...register('additionalInformation.colour')} />
          )}
        />
      )}

      {itemExists(
        [
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
          NodifiEnumKindsPurchase.Motorhome,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId="transmission"
          label="Transmission"
          error={!!errors.additionalInformation?.transmission}
          errorMessage={errors.additionalInformation?.transmission?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="additionalInformation.transmission"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="transmission"
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={transmissionOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={transmissionOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      )}

      {itemExists(
        [
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
          NodifiEnumKindsPurchase.Motorhome,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId={'odometer'}
          label={'Odometer'}
          error={!!errors.additionalInformation?.odometer}
          errorMessage={errors.additionalInformation?.odometer?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'odometer'}
              name={'additionalInformation.odometer'}
              control={control}
              error={error}
              maxValue={maxOdometerValue}
              suffix="km"
            />
          )}
        />
      )}

      {itemExists(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
        ],
        kind
      ) && (
        <FieldWrapper
          fieldId={'hours'}
          label={'Hours'}
          error={!!errors.additionalInformation?.hours}
          errorMessage={errors.additionalInformation?.hours?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'hours'}
              name={'additionalInformation.hours'}
              control={control}
              error={error}
              maxValue={maxHoursValue}
            />
          )}
        />
      )}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], kind) && (
        <FieldWrapper
          fieldId="fuelType"
          label="Fuel Type"
          error={!!errors.additionalInformation?.fuelType}
          errorMessage={errors.additionalInformation?.fuelType?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="additionalInformation.fuelType"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="fuelType"
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={fuelTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={fuelTypeOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      )}
    </LayoutGrid>
  );
};
