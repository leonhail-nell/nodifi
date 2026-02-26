import Search from '@mui/icons-material/Search';
import { Button, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import { memo, useCallback, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { Modal, conditionOptions } from '../../../constants';
import { useModal } from '../../../hooks';
import { SecuritiesEditFormSchemaType } from '../../../schemas';
import { Autograb } from '../../Autograb/Autograb.component';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { YearField } from '../../Forms/YearField.component';

export const SecurityDetails = memo(({ kind }: { kind?: string }) => {
  const [vehicle, setVehicle] = useState<App.Autograb.Data.VehicleData | null>();
  const [open, close, isOpen] = useModal(Modal.AutograbDrawer);
  const {
    formState: { errors },
    control,
    register,
    setValue,
  } = useFormContext<SecuritiesEditFormSchemaType>();

  const handleSelectVehicle = useCallback(
    (vehicle: App.Autograb.Data.VehicleData) => {
      setValue('securityDetails.yearOfManufacture', vehicle.year);
      setValue('securityDetails.make', vehicle.make);
      setValue('securityDetails.model', vehicle.model);
      setValue('securityDetails.variant', vehicle.badge ?? '');
      setValue('additionalInformation.nvic', vehicle.id);
    },
    [setValue]
  );

  return (
    <>
      <BaseDrawer
        open={!!isOpen}
        image={
          <img
            src="https://autograb.com.au/wp-content/uploads/2023/11/ourbrands_autograb.svg"
            alt="Autograb"
            height={28}
          />
        }
        onClose={close}
        primaryAction={{
          text: 'Use Selected',
          buttonProps: {
            disabled: !vehicle,
          },
          onClick: () => {
            if (vehicle) {
              handleSelectVehicle(vehicle);
            }

            close();
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: close,
          buttonProps: {
            variant: 'light',
          },
        }}
      >
        <Autograb onSelected={(v) => setVehicle(v ?? null)} />
      </BaseDrawer>
      <Stack spacing={1.5} useFlexGap>
        <Typography variant={'h3'} color="text.primary">
          Security Details
        </Typography>
        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            fieldId="condition"
            label="Condition"
            error={!!errors.securityDetails?.condition}
            errorMessage={errors.securityDetails?.condition?.message}
            renderField={() => (
              <Controller
                control={control}
                name="securityDetails.condition"
                render={({ field }) => (
                  <ToggleButtonGroup fullWidth {...field} exclusive id="condition">
                    {conditionOptions.map((option) => (
                      <ToggleButton key={option.value} sx={{ flexGrow: 1 }} value={option.value}>
                        {option.label}
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </LayoutGrid>
        {itemExists([NodifiEnumKindsPurchase.MotorVehicle], kind) && (
          <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
            <Stack direction={'row'} justifyContent="space-between" alignItems="center">
              <Typography variant="h6">Find Vehicle</Typography>
              <Button onClick={open} startIcon={<Search />} variant={'light'}>
                Search
              </Button>
            </Stack>
          </LayoutGrid>
        )}
        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            fieldId="yearOfManufacture"
            label="Year of Manufacture"
            error={!!errors.securityDetails?.yearOfManufacture}
            errorMessage={errors.securityDetails?.yearOfManufacture?.message}
            renderField={(error) => (
              <YearField
                id={'yearOfManufacture'}
                name={'securityDetails.yearOfManufacture'}
                control={control}
                error={error}
              />
            )}
          />
          <FieldWrapper
            fieldId="make"
            label="Make"
            error={!!errors.securityDetails?.make}
            errorMessage={errors.securityDetails?.make?.message}
            renderField={(error) => <TextField error={error} id={'make'} {...register('securityDetails.make')} />}
          />
          <FieldWrapper
            fieldId="model"
            label="Model"
            error={!!errors.securityDetails?.model}
            errorMessage={errors.securityDetails?.model?.message}
            renderField={(error) => <TextField error={error} id={'model'} {...register('securityDetails.model')} />}
          />
          <FieldWrapper
            fieldId="variant"
            label="Variant"
            error={!!errors.securityDetails?.variant}
            errorMessage={errors.securityDetails?.variant?.message}
            renderField={(error) => <TextField error={error} id={'variant'} {...register('securityDetails.variant')} />}
          />
        </LayoutGrid>
      </Stack>
    </>
  );
});
