import { BaseDrawer, FieldWrapper, GlassGuide, LayoutGrid, YearField } from '@/components';
import { Modal, conditionOptions } from '@/constants';
import { useModal } from '@/hooks';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { itemExists } from '@/utils';
import { Search } from '@mui/icons-material';
import { Button, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { memo, useCallback, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { SecurityDetailsSchemaType } from './SecurityDetails.schema';

export type SecurityDetails = {
  securityDetails: SecurityDetailsSchemaType;
};

export const SecurityDetails = memo(({ kind }: { kind?: string }) => {
  const [vehicle, setVehicle] = useState<App.Data.GlassGuide.AutoDetailsData>();
  const [kilometers, setKilometers] = useState<number>();
  const [open, close, isOpen] = useModal(Modal.GlassGuideDrawer);
  const {
    formState: { errors },
    control,
    register,
    setValue,
  } = useFormContext<SecurityDetails>();

  const handleSelectVehicle = useCallback(
    (vehicle: App.Data.GlassGuide.AutoDetailsData) => {
      setValue('securityDetails.nvic', vehicle.nvic);
      setValue('securityDetails.vehicle', {
        ...vehicle,
        retail: vehicle.retail.value,
        trade: vehicle.trade.value,
        tradeLow: vehicle.tradeLow.value,
        rrp: vehicle.rrp.value,
        adjustedKilometers: kilometers,
      });
      setVehicle(undefined);
      setKilometers(undefined);
    },
    [kilometers, setValue]
  );

  return (
    <>
      <BaseDrawer
        open={!!isOpen}
        title={"Glass's Guide"}
        onClose={close}
        primaryAction={{
          text: 'Use Selected',
          buttonProps: {
            disabled: !vehicle,
          },
          onClick: () => {
            vehicle && handleSelectVehicle(vehicle);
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
        <GlassGuide onSelected={setVehicle} onChangeKilometers={setKilometers} />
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
