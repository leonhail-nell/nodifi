import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { NodifiEnumValuesOccupancySituation, NodifiEnumValuesResidentialSituation } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { DateFormat, Modal } from '../../../constants';
import { useCopyExistingAddress, useCopyableAddresses, useModal } from '../../../hooks';
import { useNotifications } from '../../../providers/NotificationsProvider';
import { CopyExistingAddressDrawerSchemaType, copyExistingAddressDrawerSchema } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

interface CopyExistingAddressDrawerProps {
  personId?: string;
}

export const CopyExistingAddressDrawer = ({ personId }: CopyExistingAddressDrawerProps) => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.PeopleCopyExistingAddress);
  const addresses = useCopyableAddresses(application, personId);
  const { mutate: copyExistingAddress, isLoading: copyExistingAddressIsLoading } = useCopyExistingAddress();
  const { addNotification } = useNotifications();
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
    if (!application || !personId) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) =>
        copyExistingAddress(
          {
            application,
            people: personId,
            data,
          },
          {
            onSuccess: () => close(),
            onError: () =>
              addNotification({
                title: 'Failed to copy existing address',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, copyExistingAddress, application, personId, close, addNotification]);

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
        buttonProps: {
          loading: copyExistingAddressIsLoading,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCancel,
      }}
      PaperProps={{ sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '35%', xl: '35%' } } }}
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
