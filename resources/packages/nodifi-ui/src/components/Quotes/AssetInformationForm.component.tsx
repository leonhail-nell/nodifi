import Search from '@mui/icons-material/Search';
import { Autocomplete, Button, Stack, TextField, ToggleButton, ToggleButtonGroup, Tooltip } from '@mui/material';
import {
  EnumsQuoteAssetType,
  EnumsQuoteElectricVehicle,
  TypeOfEnumsQuoteAssetPurchaseType,
  TypeOfEnumsQuoteAssetTypeLeisure,
  TypeOfEnumsQuoteAssetTypeOtherEquipment,
} from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import {
  Control,
  Controller,
  UseFormGetValues,
  UseFormRegister,
  UseFormResetField,
  UseFormSetValue,
  useFormState,
  useWatch,
} from 'react-hook-form';
import {
  assetConditionOptions,
  assetTypeOptions,
  electricVehicleOptions,
  LayoutContext,
  subtypeOptions,
  TypeOfLayoutContext,
  vendorTypeOptions,
} from '../../constants';
import { QuoteFormSchemaType } from '../../schemas';
import { Autograb } from '../Autograb/Autograb.component';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { YearField } from '../Forms/YearField.component';

type AssetSubTypeOption = {
  label: string;
  value: TypeOfEnumsQuoteAssetTypeLeisure & TypeOfEnumsQuoteAssetPurchaseType & TypeOfEnumsQuoteAssetTypeOtherEquipment;
};

export const AssetInformationForm = ({
  layoutContext = LayoutContext.inline,
  control,
  getValues,
  register,
  resetField,
  setValue,
}: {
  layoutContext?: TypeOfLayoutContext;
  control: Control<QuoteFormSchemaType>;
  getValues: UseFormGetValues<QuoteFormSchemaType>;
  register: UseFormRegister<QuoteFormSchemaType>;
  resetField: UseFormResetField<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
}) => {
  const [autograbOpen, setAutograbOpen] = useState(false);
  const [autograbVehicle, setAutograbVehicle] = useState<App.Autograb.Data.VehicleData | null>();
  const { errors } = useFormState({ control });

  const [vehicleKnown, assetType] = useWatch({
    control,
    name: ['assetInformation.vehicleKnown', 'assetInformation.assetType'],
  });

  const isMotorVehicleAsset = useMemo(() => assetType === EnumsQuoteAssetType.MotorVehicle, [assetType]);
  const isDrawerContext = useMemo(() => layoutContext === LayoutContext.drawer, [layoutContext]);

  const handleAssetTypeChange = useCallback(() => {
    setValue('assetInformation.assetSubtype', '');
    setValue('assetInformation.electricVehicle', EnumsQuoteElectricVehicle.No);
  }, [setValue]);

  const handleSearchVehicle = useCallback(() => {
    setAutograbOpen(!autograbOpen);
  }, [setAutograbOpen, autograbOpen]);

  const handleSelectVehicle = useCallback(
    (selectedVehicle: App.Autograb.Data.VehicleData) => {
      setValue('assetInformation.assetNvic', selectedVehicle.id);
      setValue('assetInformation.yearOfManufacture', selectedVehicle.year);
      setAutograbOpen(false);
    },
    [setValue]
  );

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: isDrawerContext ? 4 : 6 }}>
      <FieldWrapper
        fieldId={'assetType'}
        label={'Asset Type'}
        error={!!errors.assetInformation?.assetType}
        errorMessage={errors.assetInformation?.assetType?.message}
        renderField={(error, id) => (
          <Controller
            control={control}
            name={'assetInformation.assetType'}
            render={({ field: { onChange, value, ...field } }) => (
              <Autocomplete
                id={id}
                onChange={(_, data) => {
                  onChange(data?.value);
                  handleAssetTypeChange();
                }}
                value={assetTypeOptions.find((o) => o.value === value)}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={assetTypeOptions}
                renderInput={(params) => <TextField {...params} {...field} error={error} variant={'outlined'} />}
                disableClearable
              />
            )}
          />
        )}
      />

      {assetType === EnumsQuoteAssetType.LeisureGoods ||
      assetType === EnumsQuoteAssetType.HeavyVehicles ||
      assetType === EnumsQuoteAssetType.OtherEquipment ? (
        <FieldWrapper
          fieldId={'assetSubtype'}
          label={'Asset Subtype'}
          error={!!errors.assetInformation?.assetSubtype}
          errorMessage={errors.assetInformation?.assetSubtype?.message}
          renderField={(_, id) => (
            <Controller
              control={control}
              name={'assetInformation.assetSubtype'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={(subtypeOptions[assetType].find((o) => o.value === value) as AssetSubTypeOption) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={subtypeOptions[assetType] as AssetSubTypeOption[]}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} variant={'outlined'} />}
                />
              )}
            />
          )}
        />
      ) : (
        isMotorVehicleAsset && (
          <FieldWrapper
            fieldId={'electricVehicle'}
            label={'Electric Vehicle'}
            error={!!errors.assetInformation?.electricVehicle}
            errorMessage={errors.assetInformation?.electricVehicle?.message}
            renderField={() => (
              <Controller
                control={control}
                name={'assetInformation.electricVehicle'}
                render={({ field: { onChange, ...field } }) => (
                  <ToggleButtonGroup {...field} onChange={(_e, v) => onChange(v)} exclusive fullWidth>
                    {electricVehicleOptions.map((option, idx) => (
                      <ToggleButton
                        key={idx}
                        sx={{ flex: option.value === EnumsQuoteElectricVehicle.FullElectric ? 2 : 1 }}
                        value={option.value}
                      >
                        <Tooltip title={option.value}>
                          <span>{option.label}</span>
                        </Tooltip>
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        )
      )}

      <FieldWrapper
        fieldId={'vendorType'}
        label={'Vendor Type'}
        error={!!errors.assetInformation?.vendorType}
        errorMessage={errors.assetInformation?.vendorType?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'assetInformation.vendorType'}
            render={({ field: { onChange, ...field } }) => (
              <ToggleButtonGroup {...field} onChange={(_e, v) => onChange(v)} exclusive fullWidth>
                {vendorTypeOptions.map((option, idx) => (
                  <ToggleButton key={idx} sx={{ flex: option.value === 'Private Sale' ? 2 : 1 }} value={option.value}>
                    {option.label}
                  </ToggleButton>
                ))}
              </ToggleButtonGroup>
            )}
          />
        )}
      />

      <FieldWrapper
        fieldId={'assetCondition'}
        label={'Asset Condition'}
        error={!!errors.assetInformation?.assetCondition}
        errorMessage={errors.assetInformation?.assetCondition?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'assetInformation.assetCondition'}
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

      {isMotorVehicleAsset && (
        <FieldWrapper
          fieldId={'vehicleKnown'}
          label={'Vehicle Known'}
          error={!!errors.assetInformation?.vehicleKnown}
          errorMessage={errors.assetInformation?.vehicleKnown?.message}
          renderField={() => (
            <Controller
              control={control}
              name={'assetInformation.vehicleKnown'}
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
                    onClick={() => resetField('assetInformation.assetNvic')}
                  >
                    No
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
      )}

      {isMotorVehicleAsset && vehicleKnown === true ? (
        <FieldWrapper
          fieldId={'vehicleId'}
          label={'Vehicle'}
          error={!!errors.assetInformation?.assetNvic}
          errorMessage={errors.assetInformation?.assetNvic?.message}
          renderField={(error, id) => (
            <Stack display={'flex'} flexDirection={'row'} gap={2}>
              <TextField
                disabled
                id={id}
                sx={{ flexGrow: 1 }}
                {...register('assetInformation.assetNvic')}
                error={error}
              />
              <Button startIcon={<Search />} variant={'contained'} onClick={handleSearchVehicle}>
                {getValues('assetInformation.assetNvic') ? 'Edit' : 'Search'}
              </Button>
            </Stack>
          )}
        />
      ) : (
        <FieldWrapper
          fieldId={'yearOfManufacture'}
          label={'Year of Manufacture'}
          error={!!errors.assetInformation?.yearOfManufacture}
          errorMessage={errors.assetInformation?.yearOfManufacture?.message}
          renderField={(error, id) => (
            <YearField
              control={control}
              name={'assetInformation.yearOfManufacture'}
              fullWidth
              id={id}
              sx={{ flexGrow: 1 }}
              error={error}
            />
          )}
        />
      )}

      <BaseDrawer
        open={autograbOpen}
        image={
          <img
            src="https://autograb.com.au/wp-content/uploads/2023/11/ourbrands_autograb.svg"
            alt="Autograb"
            height={28}
          />
        }
        onClose={() => setAutograbOpen(false)}
        primaryAction={{
          text: 'Use Selected',
          onClick: () => autograbVehicle && handleSelectVehicle(autograbVehicle),
          buttonProps: {
            disabled: !autograbVehicle,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => setAutograbOpen(false),
        }}
      >
        <Autograb onSelected={(vehicle) => setAutograbVehicle(vehicle ?? null)} />
      </BaseDrawer>
    </LayoutGrid>
  );
};
