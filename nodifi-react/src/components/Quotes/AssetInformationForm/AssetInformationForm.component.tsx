import { AssetInformationFormSchemaType, FieldWrapper, GlassGuide, MaskedTextField } from '@/components';
import { assetConditionOptions, assetTypeOptions, subtypeOptions, vendorTypeOptions } from '@/constants';
import {
  EnumsQuoteAssetType,
  TypeOfEnumsQuoteAssetPurchaseType,
  TypeOfEnumsQuoteAssetTypeLeisure,
  TypeOfEnumsQuoteAssetTypeOtherEquipment,
} from '@/types/enums';
import { YearMask } from '@/utils';
import { Search } from '@mui/icons-material';
import {
  Autocomplete,
  Box,
  Button,
  Drawer,
  Grid,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
} from '@mui/material';
import { useCallback, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type AssetSubTypeOption = {
  label: string;
  value: TypeOfEnumsQuoteAssetTypeLeisure & TypeOfEnumsQuoteAssetPurchaseType & TypeOfEnumsQuoteAssetTypeOtherEquipment;
};

export const AssetInformationForm = () => {
  const {
    formState: { errors },
    watch,
    control,
    register,
    resetField,
    getValues,
    setValue,
  } = useFormContext<{ assetInformation: AssetInformationFormSchemaType }>();
  const [glassGuideOpen, setGlassGuideOpen] = useState(false);
  const vehicleKnown = watch('assetInformation.vehicleKnown');
  const assetType = watch('assetInformation.assetType');
  const isMotorVehicleAsset = assetType === EnumsQuoteAssetType.MotorVehicle;

  const handleAssetTypeChange = useCallback(() => {
    setValue('assetInformation.assetSubtype', '');
  }, [setValue]);

  const handleSearchNvic = useCallback(() => {
    setGlassGuideOpen(!glassGuideOpen);
  }, [setGlassGuideOpen, glassGuideOpen]);

  const handleSelectNvic = useCallback(
    (selectedVehicle: App.Data.GlassGuide.AutoDetailsSpecificationData) => {
      setValue('assetInformation.nvic', selectedVehicle.nvic);
      setGlassGuideOpen(false);
    },
    [setValue]
  );

  return (
    <>
      <Grid container spacing={2}>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="assetType"
            label="Asset Type"
            error={!!errors.assetInformation?.assetType}
            errorMessage={errors.assetInformation?.assetType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="assetInformation.assetType"
                render={({ field: { onChange, value, ...field } }) => (
                  <Autocomplete
                    id="assetType"
                    onChange={(_, data) => {
                      handleAssetTypeChange();
                      onChange(data?.value);
                    }}
                    value={assetTypeOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={assetTypeOptions}
                    renderInput={(params) => <TextField {...params} {...field} error={error} variant="outlined" />}
                  />
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          {(assetType === EnumsQuoteAssetType.LeisureGoods ||
            assetType === EnumsQuoteAssetType.HeavyVehicles ||
            assetType === EnumsQuoteAssetType.OtherEquipment) && (
            <FieldWrapper
              fieldId="assetSubtype"
              label="Asset Subtype"
              error={!!errors.assetInformation?.assetSubtype}
              errorMessage={errors.assetInformation?.assetSubtype?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="assetInformation.assetSubtype"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id="assetSubtype"
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      value={(subtypeOptions[assetType].find((o) => o.value === value) as AssetSubTypeOption) ?? null}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      options={subtypeOptions[assetType] as AssetSubTypeOption[]}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} variant="outlined" />}
                    />
                  )}
                />
              )}
            />
          )}
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="vendorType"
            label="Vendor Type"
            error={!!errors.assetInformation?.vendorType}
            errorMessage={errors.assetInformation?.vendorType?.message}
            renderField={() => (
              <Controller
                control={control}
                name="assetInformation.vendorType"
                render={({ field: { onChange, ...field } }) => (
                  <ToggleButtonGroup {...field} onChange={(_e, v) => onChange(v)} exclusive fullWidth>
                    {vendorTypeOptions.map((option, idx) => (
                      <ToggleButton key={idx} sx={{ flexGrow: 1 }} value={option.value}>
                        {option.label}
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="assetCondition"
            label="Asset Condition"
            error={!!errors.assetInformation?.assetCondition}
            errorMessage={errors.assetInformation?.assetCondition?.message}
            renderField={() => (
              <Controller
                control={control}
                name="assetInformation.assetCondition"
                render={({ field: { onChange, ...field } }) => (
                  <ToggleButtonGroup {...field} onChange={(_e, v) => onChange(v)} exclusive fullWidth>
                    {assetConditionOptions.map((option, idx) => (
                      <ToggleButton key={idx} sx={{ flexGrow: 1 }} value={option.value}>
                        {option.label}
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </Grid>
        {isMotorVehicleAsset && (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="vehicleKnown"
              label="Vehicle Known"
              error={!!errors.assetInformation?.vehicleKnown}
              errorMessage={errors.assetInformation?.vehicleKnown?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="assetInformation.vehicleKnown"
                  render={({ field: { onChange, ...field } }) => (
                    <ToggleButtonGroup onChange={(_e, d) => onChange(d)} {...field} exclusive fullWidth>
                      <ToggleButton
                        sx={{ flexGrow: 1 }}
                        value={true}
                        onClick={() => resetField('assetInformation.yearOfManufacture')}
                      >
                        Yes
                      </ToggleButton>
                      <ToggleButton
                        sx={{ flexGrow: 1 }}
                        value={false}
                        onClick={() => resetField('assetInformation.nvic')}
                      >
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          </Grid>
        )}
        <Grid item sm={6}>
          {isMotorVehicleAsset && vehicleKnown === true ? (
            <FieldWrapper
              fieldId="nvicLabel"
              label="NVIC"
              error={!!errors.assetInformation?.nvic}
              errorMessage={errors.assetInformation?.nvic?.message}
              renderField={() => (
                <Stack display={'flex'} flexDirection={'row'} gap={2}>
                  <TextField
                    disabled
                    id="nvic"
                    sx={{ flexGrow: 1 }}
                    {...register('assetInformation.nvic')}
                    error={!!errors.assetInformation?.nvic}
                  />
                  <Button startIcon={<Search />} variant={'contained'} onClick={handleSearchNvic}>
                    {getValues('assetInformation.nvic') ? 'Edit' : 'Search'}
                  </Button>
                </Stack>
              )}
            />
          ) : (
            <FieldWrapper
              fieldId="yearOfManufacture"
              label="Year of Manufacture"
              error={!!errors.assetInformation?.yearOfManufacture}
              errorMessage={errors.assetInformation?.yearOfManufacture?.message}
              renderField={() => (
                <MaskedTextField
                  maskOptions={{ mask: YearMask }}
                  ptRegister={register('assetInformation.yearOfManufacture')}
                  name={'assetInformation.yearOfManufacture'}
                  fullWidth
                  id="yearOfManufacture"
                  sx={{ flexGrow: 1 }}
                  error={!!errors.assetInformation?.yearOfManufacture}
                />
              )}
            />
          )}
        </Grid>
      </Grid>
      <Drawer open={glassGuideOpen} anchor={'right'} ModalProps={{ onClose: () => setGlassGuideOpen(!glassGuideOpen) }}>
        <Box sx={{ maxWidth: 900, minWidth: 900, paddingX: 4, paddingY: 2 }}>
          <GlassGuide
            onSelectNvic={(vehicle: App.Data.GlassGuide.AutoDetailsSpecificationData) => handleSelectNvic(vehicle)}
          />
        </Box>
      </Drawer>
    </>
  );
};
