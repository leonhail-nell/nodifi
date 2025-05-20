import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField, ToggleButton } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { NodifiEnumValuesOccupancySituation, NodifiEnumValuesResidentialSituation } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { DateFormat, Modal } from '../../../constants';
import { useCopyExistingAddress, useCopyableAddresses, useModal } from '../../../hooks';
import { useNotifications } from '../../../providers/NotificationsProvider';
import { CopyExistingAddressDrawerSchemaType, copyExistingAddressDrawerSchema } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

interface CopyExistingAddressDrawerProps {
  personId?: string;
  hasCurrentAddress?: boolean;
}

export const CopyExistingAddressDrawer = ({ personId, hasCurrentAddress = false }: CopyExistingAddressDrawerProps) => {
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
      sharedOwnership: null,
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
    setValue,
    formState: { errors },
    handleSubmit,
  } = methods;

  const { startDate, addressId, type, sharedOwnership } = watch();

  const hideEndDate = type === NodifiEnumValuesOccupancySituation.Current || type === null;

  const selectedAddress = useMemo(
    () => addresses.data?.find((address) => address.id === addressId),
    [addresses.data, addressId]
  );

  const occupancySituationOptions = useMemo(
    () =>
      hasCurrentAddress
        ? Object.values(NodifiEnumValuesOccupancySituation).filter(
            (o) => o !== NodifiEnumValuesOccupancySituation.Current
          )
        : Object.values(NodifiEnumValuesOccupancySituation),
    [hasCurrentAddress]
  );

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

  const handleChangeSharedOwnership = useCallback(
    (_: React.MouseEvent<HTMLElement>, value: boolean) => {
      if (!value) {
        setValue('situation', null);
        setValue('endDate', null);
        setValue('startDate', null);
        return;
      }

      setValue('situation', selectedAddress?.situation ?? null);
      setValue('endDate', selectedAddress?.endDate ? new Date(selectedAddress?.endDate) : null);
      setValue('startDate', selectedAddress?.startDate ? new Date(selectedAddress?.startDate) : null);
    },
    [setValue, selectedAddress]
  );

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
                    options={occupancySituationOptions}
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

          {type === NodifiEnumValuesOccupancySituation.Current && (
            <FieldWrapper
              label="Does the individual own this asset and expense with the other individual?"
              fieldId="sharedOwnership"
              error={!!errors.sharedOwnership}
              errorMessage={errors.sharedOwnership?.message}
              renderField={(_, id) => (
                <ToggleButtonField
                  control={control}
                  name={'sharedOwnership'}
                  id={id}
                  onChange={handleChangeSharedOwnership}
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          )}

          {!sharedOwnership && (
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
          )}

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
