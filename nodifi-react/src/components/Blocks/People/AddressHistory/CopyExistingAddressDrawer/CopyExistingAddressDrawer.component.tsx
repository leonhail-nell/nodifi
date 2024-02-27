import { AddressField, BaseDrawer, FieldWrapper } from '@/components';
import { DateFormat, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { NodifiEnumValuesOccupancySituation, NodifiEnumValuesResidentialSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import {
  CopyExistingAddressDrawerSchemaType,
  copyExistingAddressDrawerSchema,
} from './CopyExistingAddressDrawer.schema';

export const CopyExistingAddressDrawer = () => {
  const [, close, isOpen] = useModal(Modal.PeopleCopyExistingAddress);
  const methods = useForm<CopyExistingAddressDrawerSchemaType>({
    resolver: zodResolver(copyExistingAddressDrawerSchema),
    defaultValues: {
      type: null,
      situation: null,
      address: {
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        postcode: '',
        state: '',
        fullAddress: '',
        placeId: '',
      },
      startDate: null,
      endDate: null,
    },
    mode: 'onChange',
  });
  const {
    control,
    watch,
    reset,
    formState: { errors },
  } = methods;

  const startDate = watch('startDate');
  const type = watch('type');

  const hideEndDate = type === NodifiEnumValuesOccupancySituation.Current || type === null;

  const handleSave = () => {
    // TODO: perform mutation here
  };

  const handleCancel = () => {
    reset();
    close();
  };

  return (
    <BaseDrawer
      title={'Copy Existing Address'}
      open={isOpen}
      onClose={handleCancel}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCancel,
      }}
    >
      <FormProvider {...methods}>
        <Stack>
          <FieldWrapper
            label="Type"
            fieldId="type"
            error={!!errors.type}
            errorMessage={errors.type?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="type"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="type"
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value ?? null}
                    options={Object.values(NodifiEnumValuesOccupancySituation)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />

          <AddressField fieldId={'address'} />

          <FieldWrapper
            label="Situation"
            fieldId="situation"
            error={!!errors.situation}
            errorMessage={errors.situation?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="situation"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="situation"
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value ?? null}
                    options={Object.values(NodifiEnumValuesResidentialSituation)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            label="Start Date"
            fieldId="startDate"
            error={!!errors.startDate}
            errorMessage={errors.startDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="startDate"
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    {...field}
                    slotProps={{
                      textField: { error, id: 'startDate' },
                    }}
                  />
                )}
              />
            )}
          />

          {!hideEndDate && (
            <FieldWrapper
              label="End Date"
              fieldId="endDate"
              error={!!errors.endDate}
              errorMessage={errors.endDate?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name="endDate"
                  render={({ field: { value, onChange, ...field } }) => (
                    <DesktopDatePicker
                      format={DateFormat.DAY_MONTH_YEAR}
                      value={value ?? null}
                      onChange={(value) => {
                        onChange(value);
                      }}
                      minDate={startDate}
                      {...field}
                      slotProps={{
                        textField: { error, id: 'endDate' },
                      }}
                    />
                  )}
                />
              )}
            />
          )}
        </Stack>
      </FormProvider>
    </BaseDrawer>
  );
};
