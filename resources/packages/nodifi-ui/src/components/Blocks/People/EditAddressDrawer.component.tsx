import { DevTool } from '@hookform/devtools';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Divider, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import {
  NodifiEnumValuesFinancialInstitution,
  NodifiEnumValuesOccupancySituation,
  NodifiEnumValuesResidentialSituation,
} from '@nodifi/types';
import {
  Dispatch,
  forwardRef,
  SetStateAction,
  useCallback,
  useEffect,
  useImperativeHandle,
  useMemo,
  useState,
} from 'react';
import { Controller, FormProvider, useForm, UseFormReturn, useWatch } from 'react-hook-form';
import { DateFormat, Modal, PeopleFrequencyOptions } from '../../../constants';
import { useAddAddress, useAddress, useModal, useUpdateAddress } from '../../../hooks';
import { useNotifications } from '../../../providers/NotificationsProvider';
import { editAddressDrawerSchema, EditAddressDrawerSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export interface AddressFormMethods {
  control: UseFormReturn<EditAddressDrawerSchemaType>['control'];
  setValue: UseFormReturn<EditAddressDrawerSchemaType>['setValue'];
  setShowManualAddress: Dispatch<SetStateAction<boolean>>;
}

interface EditAddressDrawerProps {
  onDelete?: () => void;
  onClose?: () => void;
  applicationId?: string;
  personId?: string;
  addressId?: string;
  prefilledEndDate?: Date;
  addAddress?: boolean;
  hasCurrentAddress?: boolean;
}

const EditAddressDrawerFormDefaults = {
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
  expenseDetails: {
    paymentAmount: '',
    paymentFrequency: null,
  },
  assetDetails: {
    assetValue: '',
  },
  liabilityDetails: {
    financialInstitution: null,
    otherInstitution: '',
    amountOwing: '',
    amountFinanced: '',
  },
};

export const EditAddressDrawer = forwardRef<AddressFormMethods, EditAddressDrawerProps>(
  (
    {
      onDelete,
      onClose,
      applicationId,
      personId,
      addressId,
      prefilledEndDate,
      hasCurrentAddress = false,
      addAddress = false,
    },
    ref
  ) => {
    const [, close, isOpen] = useModal(addAddress ? Modal.PeopleAddAddress : Modal.PeopleEditAddress);
    const { mutate: updateAddressMutation, isPending: updateAddressIsLoading } = useUpdateAddress();
    const { mutate: addAddressMutation, isPending: addAddressIsLoading } = useAddAddress();
    const { data: address, isSuccess: addressIsSuccess } = useAddress(applicationId, addressId);
    const { addNotification } = useNotifications();
    const [showManualAddress, setShowManualAddress] = useState(false);

    const methods = useForm<EditAddressDrawerSchemaType>({
      resolver: zodResolver(editAddressDrawerSchema),
      defaultValues: EditAddressDrawerFormDefaults,
      ...(addressIsSuccess && !addAddress && { values: address }),
      mode: 'onBlur',
    });

    const {
      control,
      register,
      reset,
      formState: { errors },
      handleSubmit,
      setValue,
    } = methods;

    useImperativeHandle(ref, () => ({
      setShowManualAddress,
      setValue,
      control,
    }));

    const [type, situation, financialInstitution, startDate] = useWatch({
      control,
      name: ['type', 'situation', 'liabilityDetails.financialInstitution', 'startDate'],
    });

    const showAssetDetails =
      type === NodifiEnumValuesOccupancySituation.Current &&
      (situation === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
        situation === NodifiEnumValuesResidentialSituation.OwnOutright);

    const showLiabilityDetails =
      type === NodifiEnumValuesOccupancySituation.Current &&
      situation === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied;

    const showExpenseDetails =
      type === NodifiEnumValuesOccupancySituation.Current &&
      situation !== null &&
      situation !== NodifiEnumValuesResidentialSituation.OwnOutright;

    const showOtherInstitution = financialInstitution === NodifiEnumValuesFinancialInstitution.Other;

    const hideEndDate = type === NodifiEnumValuesOccupancySituation.Current || type === null;

    const occupancySituationOptions = useMemo(
      () =>
        hasCurrentAddress
          ? Object.values(NodifiEnumValuesOccupancySituation).filter(
              (o) => o !== NodifiEnumValuesOccupancySituation.Current
            )
          : Object.values(NodifiEnumValuesOccupancySituation),
      [hasCurrentAddress]
    );

    const handleSuccessfulMutation = useCallback(() => {
      reset(EditAddressDrawerFormDefaults);
      close();
    }, [close, reset]);

    const handleAddAddress = useCallback(() => {
      if (!applicationId || !personId) {
        return addNotification({
          title: 'Application or person ID is missing',
          severity: 'error',
        });
      }

      handleSubmit(
        (data) =>
          addAddressMutation(
            {
              application: applicationId,
              people: personId,
              data,
            },
            {
              onSuccess: handleSuccessfulMutation,
            }
          ),
        (errors) => console.error('Form errors: ', errors)
      )();
    }, [applicationId, personId, handleSubmit, addNotification, addAddressMutation, handleSuccessfulMutation]);

    const handleUpdateAddress = useCallback(() => {
      if (!applicationId || !personId || !addressId) {
        return addNotification({
          title: 'Application or person ID is missing',
          severity: 'error',
        });
      }

      handleSubmit(
        (data) =>
          updateAddressMutation(
            {
              application: applicationId,
              people: personId,
              occupancy: addressId,
              data,
            },
            {
              onSuccess: handleSuccessfulMutation,
            }
          ),
        (errors) => console.error('Form errors: ', errors)
      )();
    }, [
      applicationId,
      personId,
      addressId,
      handleSubmit,
      addNotification,
      updateAddressMutation,
      handleSuccessfulMutation,
    ]);

    const handleSave = useCallback(() => {
      if (addAddress) {
        handleAddAddress();
      } else {
        handleUpdateAddress();
      }
    }, [addAddress, handleAddAddress, handleUpdateAddress]);

    const handleCancel = () => {
      onClose?.();
      close();
    };

    useEffect(() => {
      setValue(
        'type',
        hasCurrentAddress ? NodifiEnumValuesOccupancySituation.Previous : NodifiEnumValuesOccupancySituation.Current
      );

      if (hasCurrentAddress && prefilledEndDate) {
        setValue('endDate', prefilledEndDate);
      } else {
        setValue('endDate', null);
      }
    }, [hasCurrentAddress, prefilledEndDate, setValue]);

    return (
      <BaseDrawer
        title={`${addAddress ? 'Add' : 'Edit'} Address`}
        open={isOpen}
        onClose={handleCancel}
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: addAddress ? addAddressIsLoading : updateAddressIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: handleCancel,
        }}
        tertiaryAction={
          onDelete
            ? {
                text: 'Delete',
                buttonProps: { variant: 'text', color: 'error' },
                onClick: onDelete,
              }
            : undefined
        }
        PaperProps={{ sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '35%', xl: '35%' } } }}
      >
        <FormProvider {...methods}>
          <DevTool control={control} />

          <Stack spacing={1}>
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
                          if (data === NodifiEnumValuesOccupancySituation.Current) {
                            setValue('endDate', null);
                          }

                          onChange(data);
                        }}
                        value={value ?? null}
                        options={occupancySituationOptions}
                        isOptionEqualToValue={(option, value) => option === value}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />

              <AddressField fieldId={'address'} breakPoints={{ xs: 12, md: 4 }} showManualAddress={showManualAddress} />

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

              <Divider sx={{ marginTop: 1, marginBottom: 2 }} />
            </Stack>

            {showExpenseDetails && (
              <Stack spacing={1}>
                <Typography variant="h4" color="text.secondary">
                  Expense Details
                </Typography>

                <Stack>
                  <FieldWrapper
                    label="Payment Amount"
                    fieldId="paymentAmount"
                    error={!!errors.expenseDetails?.paymentAmount}
                    errorMessage={errors.expenseDetails?.paymentAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        name="expenseDetails.paymentAmount"
                        error={error}
                        decimalScale={2}
                      />
                    )}
                  />

                  <FieldWrapper
                    label="Payment Frequency"
                    fieldId="paymentFrequency"
                    error={!!errors.expenseDetails?.paymentFrequency}
                    errorMessage={errors.expenseDetails?.paymentFrequency?.message}
                    renderField={(error) => (
                      <Controller
                        control={control}
                        name="expenseDetails.paymentFrequency"
                        render={({ field: { ref, onChange, value, ...field } }) => (
                          <Autocomplete
                            id="paymentFrequency"
                            onChange={(_, data) => {
                              onChange(data?.value);
                            }}
                            value={PeopleFrequencyOptions.find((o) => o.value === value) ?? null}
                            options={PeopleFrequencyOptions}
                            renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                          />
                        )}
                      />
                    )}
                  />
                </Stack>
              </Stack>
            )}

            {showAssetDetails && (
              <Stack spacing={1}>
                <Typography variant="h4" color="text.secondary">
                  Asset Details
                </Typography>

                <FieldWrapper
                  label="Asset Value"
                  fieldId="type"
                  error={!!errors.assetDetails?.assetValue}
                  errorMessage={errors.assetDetails?.assetValue?.message}
                  renderField={(error) => (
                    <CurrencyField control={control} name="assetDetails.assetValue" error={error} decimalScale={2} />
                  )}
                />
              </Stack>
            )}

            {showLiabilityDetails && (
              <Stack spacing={1}>
                <Typography variant="h4" color="text.secondary">
                  Liability Details
                </Typography>

                <Stack>
                  <FieldWrapper
                    label="Financial Institution"
                    fieldId="financialInstitution"
                    error={!!errors.liabilityDetails?.financialInstitution}
                    errorMessage={errors.liabilityDetails?.financialInstitution?.message}
                    renderField={(error) => (
                      <Controller
                        control={control}
                        name="liabilityDetails.financialInstitution"
                        render={({ field: { ref, onChange, value, ...field } }) => (
                          <Autocomplete
                            id="type"
                            onChange={(_, data) => {
                              onChange(data);
                            }}
                            value={value ?? null}
                            options={Object.values(NodifiEnumValuesFinancialInstitution)}
                            renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                          />
                        )}
                      />
                    )}
                  />

                  {showOtherInstitution && (
                    <FieldWrapper
                      label="Other Institution"
                      fieldId="otherInstitution"
                      error={!!errors.liabilityDetails?.otherInstitution}
                      errorMessage={errors.liabilityDetails?.otherInstitution?.message}
                      renderField={(error) => (
                        <TextField
                          id={'otherInstitution'}
                          {...register('liabilityDetails.otherInstitution')}
                          error={error}
                        />
                      )}
                    />
                  )}

                  <FieldWrapper
                    label="Amount Owing"
                    fieldId="amountOwing"
                    error={!!errors.liabilityDetails?.amountOwing}
                    errorMessage={errors.liabilityDetails?.amountOwing?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        name={'liabilityDetails.amountOwing'}
                        error={error}
                        decimalScale={2}
                      />
                    )}
                  />

                  <FieldWrapper
                    label="Amount Financed"
                    fieldId="amountFinanced"
                    error={!!errors.liabilityDetails?.amountFinanced}
                    errorMessage={errors.liabilityDetails?.amountFinanced?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        name={'liabilityDetails.amountFinanced'}
                        error={error}
                        decimalScale={2}
                      />
                    )}
                  />
                </Stack>
              </Stack>
            )}
          </Stack>
        </FormProvider>
      </BaseDrawer>
    );
  }
);
