import { BaseDrawer, FieldWrapper, GlassGuide, YearField } from '@/components';
import { Modal, conditionOptions } from '@/constants';
import { useModal } from '@/hooks';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { itemExists } from '@/utils';
import { Clear, Search } from '@mui/icons-material';
import { Box, Button, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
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
    watch,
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

  const handleClearVehicle = useCallback(() => {
    setValue('securityDetails.nvic', '');
    setValue('securityDetails.vehicle', undefined);
  }, [setValue]);

  const nvic = watch('securityDetails.nvic');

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

        <Grid container spacing={2} rowSpacing={{ xs: 0 }}>
          <Grid xs={12} sm={3}>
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
          </Grid>

          {itemExists([NodifiEnumKindsPurchase.MotorVehicle], kind) ? (
            <>
              <Grid xs={7} sm={3}>
                <FieldWrapper
                  fieldId="nvic"
                  label="NVIC - Glass's Lookup"
                  error={!!errors.securityDetails?.nvic}
                  errorMessage={errors.securityDetails?.nvic?.message}
                  renderField={(error) => (
                    <TextField
                      error={error}
                      id={'nvic'}
                      disabled
                      {...(nvic && {
                        InputProps: {
                          endAdornment: (
                            <Clear
                              sx={{
                                cursor: 'pointer',
                              }}
                              onClick={handleClearVehicle}
                            />
                          ),
                        },
                      })}
                      {...register('securityDetails.nvic')}
                    />
                  )}
                />
              </Grid>

              <Grid xs={5} sm={3}>
                <Box marginTop={3}>
                  <Button onClick={open} startIcon={<Search />} variant={'light'} sx={{ height: 52 }}>
                    Search
                  </Button>
                </Box>
              </Grid>

              <Grid sx={{ display: { xs: 'none', sm: 'block' } }} sm={3} />
            </>
          ) : (
            <Grid sx={{ display: { xs: 'none', sm: 'block' } }} sm={9} />
          )}

          <Grid xs={12} sm={3}>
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
          </Grid>

          <Grid xs={12} sm={3}>
            <FieldWrapper
              fieldId="make"
              label="Make"
              error={!!errors.securityDetails?.make}
              errorMessage={errors.securityDetails?.make?.message}
              renderField={(error) => <TextField error={error} id={'make'} {...register('securityDetails.make')} />}
            />
          </Grid>

          <Grid xs={12} sm={3}>
            <FieldWrapper
              fieldId="model"
              label="Model"
              error={!!errors.securityDetails?.model}
              errorMessage={errors.securityDetails?.model?.message}
              renderField={(error) => <TextField error={error} id={'model'} {...register('securityDetails.model')} />}
            />
          </Grid>

          <Grid xs={12} sm={3}>
            <FieldWrapper
              fieldId="variant"
              label="Variant"
              error={!!errors.securityDetails?.variant}
              errorMessage={errors.securityDetails?.variant?.message}
              renderField={(error) => (
                <TextField error={error} id={'variant'} {...register('securityDetails.variant')} />
              )}
            />
          </Grid>
        </Grid>
      </Stack>
    </>
  );
});
