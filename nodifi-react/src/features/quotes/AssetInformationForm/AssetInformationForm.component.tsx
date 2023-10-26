import { FieldWrapper, MaskedTextField } from '@/components';
import { assetConditionOptions, assetTypeOptions, getAssetSubtypeOptions, vendorTypeOptions } from '@/constants';
import { AssetInformationFormHandle, AssetInformationFormProps } from '@/features';
import { EnumsQuoteAssetType } from '@/types/enums';
import { DevTool } from '@hookform/devtools';
import { yupResolver } from '@hookform/resolvers/yup';
import { Search } from '@mui/icons-material';
import {
  Autocomplete,
  Button,
  Container,
  Grid,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
} from '@mui/material';
import { forwardRef, useImperativeHandle } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { assetInformationFormDefaultValues, assetInformationFormSchema } from './AssetInformationForm.schema';

export const AssetInformationForm = forwardRef<AssetInformationFormHandle, AssetInformationFormProps>((_props, ref) => {
  const {
    formState: { errors, isValid },
    watch,
    control,
    register,
    resetField,
    trigger,
    getValues,
  } = useForm({
    resolver: yupResolver(assetInformationFormSchema),
    defaultValues: assetInformationFormDefaultValues,
    mode: 'onChange',
  });
  useImperativeHandle(ref, () => ({
    isValid() {
      return isValid;
    },
    validate() {
      return trigger();
    },
    getValues() {
      return getValues();
    },
  }));

  const vehicleKnown = watch('vehicleKnown');
  const assetType = watch('assetType');
  const isMotorVehicleAsset = assetType === EnumsQuoteAssetType.MotorVehicle;

  const handleAssetTypeChange = (onChange: () => void) => {
    resetField('assetSubtype');
    onChange();
  };

  return (
    <Container maxWidth="md">
      <Grid container spacing={2}>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="assetType"
            label="Asset Type"
            error={!!errors.assetType}
            errorMessage={errors.assetType?.message}
          >
            <Controller
              control={control}
              name="assetType"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="assetType"
                  onChange={(_, data) => {
                    handleAssetTypeChange(() => onChange(data?.value));
                  }}
                  value={assetTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={assetTypeOptions}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} variant="outlined" />}
                />
              )}
            />
          </FieldWrapper>
        </Grid>
        {assetType === 'Leisure Goods' || assetType === 'Heavy Vehicles' || assetType === 'Other Equipment' ? (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="assetSubtype"
              label="Asset Subtype"
              error={!!errors.assetSubtype}
              errorMessage={errors.assetSubtype?.message}
            >
              <Controller
                control={control}
                name="assetSubtype"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="assetSubtype"
                    onChange={(_, data) => {
                      onChange(data?.value);
                    }}
                    value={getAssetSubtypeOptions(assetType).find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={getAssetSubtypeOptions(assetType)}
                    renderInput={(params) => <TextField {...params} {...field} inputRef={ref} variant="outlined" />}
                  />
                )}
              />
            </FieldWrapper>
          </Grid>
        ) : (
          <Grid item sm={6}></Grid>
        )}
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="vendorType"
            label="Vendor Type"
            error={!!errors.assetSubtype}
            errorMessage={errors.assetSubtype?.message}
          >
            <Controller
              control={control}
              name="vendorType"
              render={({ field }) => (
                <ToggleButtonGroup {...field} exclusive fullWidth>
                  {vendorTypeOptions.map((option, idx) => (
                    <ToggleButton key={idx} sx={{ flexGrow: 1 }} value={option.value}>
                      {option.label}
                    </ToggleButton>
                  ))}
                </ToggleButtonGroup>
              )}
            />
          </FieldWrapper>
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="assetCondition"
            label="Asset Condition"
            error={!!errors.assetCondition}
            errorMessage={errors.assetCondition?.message}
          >
            <Controller
              control={control}
              name="assetCondition"
              render={({ field }) => (
                <ToggleButtonGroup {...field} exclusive fullWidth>
                  {assetConditionOptions.map((option, idx) => (
                    <ToggleButton key={idx} sx={{ flexGrow: 1 }} value={option.value}>
                      {option.label}
                    </ToggleButton>
                  ))}
                </ToggleButtonGroup>
              )}
            />
          </FieldWrapper>
        </Grid>
        {isMotorVehicleAsset && (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="vehicleKnown"
              label="Vehicle Known"
              error={!!errors.vehicleKnown}
              errorMessage={errors.vehicleKnown?.message}
            >
              <Controller
                control={control}
                name="vehicleKnown"
                render={({ field }) => (
                  <ToggleButtonGroup {...field} exclusive fullWidth>
                    <ToggleButton sx={{ flexGrow: 1 }} value={'true'} onClick={() => resetField('yearOfManufacture')}>
                      Yes
                    </ToggleButton>
                    <ToggleButton sx={{ flexGrow: 1 }} value={'false'} onClick={() => resetField('nvic')}>
                      No
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            </FieldWrapper>
          </Grid>
        )}
        <Grid item sm={6}>
          {isMotorVehicleAsset && vehicleKnown ? (
            <FieldWrapper
              fieldId="nvicLabel"
              label="NVIC"
              error={!!errors.vehicleKnown}
              errorMessage={errors.vehicleKnown?.message}
            >
              <Stack display={'flex'} flexDirection={'row'} gap={2}>
                <TextField id="nvic" sx={{ flexGrow: 1 }} {...register('nvic')} error={!!errors.nvic} />
                <Button startIcon={<Search />} variant={'contained'}>
                  Search
                </Button>
              </Stack>
            </FieldWrapper>
          ) : (
            <FieldWrapper
              fieldId="yearOfManufacture"
              label="Year of Manufacture"
              error={!!errors.yearOfManufacture}
              errorMessage={errors.yearOfManufacture?.message}
            >
              <MaskedTextField
                maskOptions={{ mask: [/\d/, /\d/, /\d/, /\d/] }}
                ptRegister={register('yearOfManufacture')}
                name={'yearOfManufacture'}
                fullWidth
                id="yearOfManufacture"
                sx={{ flexGrow: 1 }}
                error={!!errors.yearOfManufacture}
              />
            </FieldWrapper>
          )}
        </Grid>
      </Grid>
      <DevTool control={control}></DevTool>
    </Container>
  );
});
