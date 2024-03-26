import { BaseDrawer, FieldWrapper } from '@/components';
import { DateFormat, Modal } from '@/constants';
import { useAddresses, useCopyExistingAddress, useModal, useNode } from '@/hooks';
import { NodifiEnumValuesOccupancySituation, NodifiEnumValuesResidentialSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useCallback } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import {
  CopyExistingAddressDrawerSchemaType,
  copyExistingAddressDrawerSchema,
} from './CopyExistingAddressDrawer.schema';

export const CopyExistingAddressDrawer = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const [, close, isOpen] = useModal(Modal.PeopleCopyExistingAddress);
  const addresses = useAddresses(application);
  const copyExistingAddress = useCopyExistingAddress();
  const methods = useForm<CopyExistingAddressDrawerSchemaType>({
    resolver: zodResolver(copyExistingAddressDrawerSchema),
    defaultValues: {
      type: null,
      situation: null,
      addressId: '',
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
    handleSubmit,
  } = methods;

  const startDate = watch('startDate');
  const type = watch('type');

  const hideEndDate = type === NodifiEnumValuesOccupancySituation.Current || type === null;

  const handleCopyExistingAddress = useCallback(() => {
    handleSubmit(
      (data) =>
        copyExistingAddress.mutate(
          {
            application,
            people: node.data?.entity.id,
            data,
          },
          {
            onSuccess: () => close(),
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log('Copy existing address drawer errors: ', errors)
    )();
  }, [handleSubmit, copyExistingAddress, application, node.data?.entity.id, close]);

  const handleSave = useCallback(() => {
    handleCopyExistingAddress();
  }, [handleCopyExistingAddress]);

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

          <FieldWrapper
            label="Addresses"
            fieldId="addresses"
            error={!!errors.addressId}
            errorMessage={errors.addressId?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="addressId"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="addresses"
                    onChange={(_, data) => {
                      onChange(data?.id);
                    }}
                    getOptionKey={(option) => option.id ?? ''}
                    getOptionLabel={(option) => option.address?.fullAddress || 'Address'}
                    isOptionEqualToValue={(option, value) => option.id === value.id}
                    value={addresses.data?.find((address) => value === address.id) ?? null}
                    options={addresses.data ?? []}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />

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
