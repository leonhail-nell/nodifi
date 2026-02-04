import { zodResolver } from '@hookform/resolvers/zod';
import AddShoppingCartOutlined from '@mui/icons-material/AddShoppingCartOutlined';
import AttachMoneyOutlined from '@mui/icons-material/AttachMoneyOutlined';
import BeachAccessOutlined from '@mui/icons-material/BeachAccessOutlined';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { bestTimeToContactOptions, leadPurposeOptions, loanTypeOptions, Modal } from '../../../constants';
import { useEnquirySummary, useModal, useUpdateEnquirySummary, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { editEnquiryDetailsSchema, EditEnquiryDetailsSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { IconTile } from '../../common/IconTile.component';
import { KeyValue } from '../../common/KeyValue.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { IncrementorField } from '../../Forms/IncrementorField.component';

export const EditEnquirySummaryDrawer = () => {
  const { application } = useValidatedParams('application');
  const { data: enquiryDetails, isSuccess } = useEnquirySummary({ application });
  const { mutate: updateDealEnquirySummary, isPending } = useUpdateEnquirySummary();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors },
    handleSubmit,
    reset,
  } = useForm<EditEnquiryDetailsSchemaType>({
    resolver: zodResolver(editEnquiryDetailsSchema),
    mode: 'onBlur',
    defaultValues: {
      leadPurpose: null,
      enquiryAmount: null,
      loanType: null,
      bestTimeToContact: null,
      numberOfAttempts: '0',
    },
    ...(isSuccess && {
      values: {
        leadPurpose: enquiryDetails.leadPurpose,
        enquiryAmount: enquiryDetails.enquiryAmount?.value ?? null,
        loanType: enquiryDetails.loanType,
        bestTimeToContact: enquiryDetails.bestTimeToContact,
        numberOfAttempts: enquiryDetails.numberOfAttempts?.toString() ?? '0',
      },
    }),
  });

  const [, close, isOpen] = useModal(Modal.EditEnquirySummaryDrawer);

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateDealEnquirySummary(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Enquiry details updated successfully',
                severity: 'success',
              });
              handleClose();
            },
            onError: () => {
              addNotification({
                title: 'Failed to update enquiry details',
                severity: 'error',
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, handleClose, updateDealEnquirySummary, application, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      title="Enquiry Details"
      onClose={handleClose}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: isPending,
        },
      }}
      maxWidth={600}
    >
      <Stack>
        <Stack direction="row" spacing={1.5} alignItems="center" justifyContent={'center'}>
          <IconTile
            sx={{ height: 40, width: 40, mt: 1 }}
            icon={AddShoppingCartOutlined}
            bgColour={'blueGrey.50'}
            iconColour={'text.primary'}
          />

          <Stack flex={1}>
            <FieldWrapper
              fieldId="leadPurpose"
              label="Lead Purpose"
              error={!!errors.leadPurpose}
              errorMessage={errors.leadPurpose?.message}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name="leadPurpose"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={id}
                      onChange={(_, data) => {
                        onChange(data?.value ?? null);
                      }}
                      value={leadPurposeOptions.find((o) => o.value === value) ?? null}
                      isOptionEqualToValue={(option, value) => option.value === value?.value}
                      options={leadPurposeOptions}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        </Stack>

        <Stack direction="row" spacing={1.5} alignItems="center" justifyContent={'center'}>
          <IconTile
            sx={{ height: 40, width: 40, mt: 1 }}
            icon={AttachMoneyOutlined}
            bgColour={'blueGrey.50'}
            iconColour={'text.primary'}
          />

          <Stack flex={1}>
            <FieldWrapper
              fieldId="enquiryAmount"
              label="Enquiry Amount"
              error={!!errors.enquiryAmount}
              errorMessage={errors.enquiryAmount?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  error={error}
                  control={control}
                  name="enquiryAmount"
                  decimalScale={0}
                  placeholder="0"
                  allowNegative={false}
                />
              )}
            />
          </Stack>
        </Stack>

        <Stack direction="row" spacing={1.5} alignItems="center" justifyContent={'center'}>
          <IconTile
            sx={{ height: 40, width: 40, mt: 1 }}
            icon={BeachAccessOutlined}
            bgColour={'blueGrey.50'}
            iconColour={'text.primary'}
          />

          <Stack flex={1}>
            <FieldWrapper
              fieldId="loanType"
              label="Loan Type"
              error={!!errors.loanType}
              errorMessage={errors.loanType?.message}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name="loanType"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={id}
                      onChange={(_, data) => {
                        onChange(data?.value ?? null);
                      }}
                      value={loanTypeOptions.find((o) => o.value === value) ?? null}
                      isOptionEqualToValue={(option, value) => option.value === value?.value}
                      options={loanTypeOptions}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        </Stack>

        <Stack marginLeft={6.5}>
          <Typography variant="body2" color="textSecondary" sx={{ mt: 2, mb: 1 }}>
            Other Lead Information
          </Typography>

          <FieldWrapper
            fieldId="bestTimeToContact"
            label="Best Time To Contact"
            error={!!errors.bestTimeToContact}
            errorMessage={errors.bestTimeToContact?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name="bestTimeToContact"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={bestTimeToContactOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={bestTimeToContactOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            fieldId="numberOfAttempts"
            label="Number of Attempts"
            error={!!errors.numberOfAttempts}
            errorMessage={errors.numberOfAttempts?.message}
            renderField={() => (
              <IncrementorField control={control} name="numberOfAttempts" maxValue={999} minValue={0} />
            )}
          />

          <KeyValue keyText="Original Lead Source" valueText={enquiryDetails?.originalLeadSource} />
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
