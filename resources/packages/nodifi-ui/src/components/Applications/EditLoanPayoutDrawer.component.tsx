import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, DateFormat, Modal } from '../../constants';
import { useGetPayoutDetails, useModal, useUpdatePayoutDetails } from '../../hooks';
import { useNotifications } from '../../providers';
import { EditLoanPayoutSchemaType, editLoanPayoutSchema } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const EditLoanPayoutDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.EditLoanPayoutDrawer);
  const { data: payoutDetails, isSuccess } = useGetPayoutDetails(application, isOpen, { useErrorBoundary: true });
  const { mutate: updatePayoutDetails, isLoading } = useUpdatePayoutDetails();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors },
    handleSubmit,
    reset,
  } = useForm<EditLoanPayoutSchemaType>({
    resolver: zodResolver(editLoanPayoutSchema),
    mode: 'onBlur',
    defaultValues: {
      quotedPayoutAmount: '',
      quotedPayoutExpiryDate: null,
      actualPayoutAmount: '',
      actualPayoutDate: null,
    },
    ...(isSuccess && {
      values: {
        quotedPayoutAmount: payoutDetails?.payoutQuote?.value ?? '',
        quotedPayoutExpiryDate: payoutDetails?.payoutExpiry ? new Date(payoutDetails?.payoutExpiry) : null,
        actualPayoutAmount: payoutDetails?.actualPayoutAmount?.value ?? '',
        actualPayoutDate: payoutDetails?.actualPayoutDate ? new Date(payoutDetails?.actualPayoutDate) : null,
      },
    }),
  });

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updatePayoutDetails(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Payout details updated',
                severity: 'success',
              });
              handleClose();
            },
            onError: () => {
              addNotification({
                title: 'Failed to update payout details',
                severity: 'error',
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, handleClose, updatePayoutDetails, application, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      size={BaseDrawerSizes.lg}
      title={'Edit Payout Details'}
      onClose={() => handleClose()}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => handleClose(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: isLoading,
        },
      }}
    >
      <Stack spacing={2}>
        <Typography variant="h6">Quoted</Typography>
        <LayoutGrid
          container
          spacing={3}
          breakPoints={{ xs: 12, sm: 6 }}
          justifyContent={'space-between'}
          alignItems={'center'}
        >
          <Typography variant="label">Payout Quote</Typography>
          <FieldWrapper
            fieldId={'quotedPayoutAmount'}
            label={''}
            error={!!errors.quotedPayoutAmount}
            disableHelperText
            errorMessage={errors.quotedPayoutAmount?.message}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'quotedPayoutAmount'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </LayoutGrid>
        <Divider />
        <LayoutGrid
          container
          spacing={3}
          breakPoints={{ xs: 12, sm: 6 }}
          justifyContent={'space-between'}
          alignItems={'center'}
        >
          <Typography variant="label">Payout Expiry</Typography>
          <FieldWrapper
            fieldId={'quotedPayoutExpiryDate'}
            label={''}
            error={!!errors.quotedPayoutExpiryDate}
            disableHelperText
            errorMessage={errors.quotedPayoutExpiryDate?.message}
            renderField={(error, id) => (
              <DatePickerField
                id={id}
                control={control}
                name={'quotedPayoutExpiryDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
              />
            )}
          />
        </LayoutGrid>

        <Typography variant="h6">Actual</Typography>

        <LayoutGrid
          container
          spacing={3}
          breakPoints={{ xs: 12, sm: 6 }}
          justifyContent={'space-between'}
          alignItems={'center'}
        >
          <Typography variant="label">Actual Payout Amount</Typography>
          <FieldWrapper
            fieldId={'actualPayoutAmount'}
            label={''}
            error={!!errors.actualPayoutAmount}
            disableHelperText
            errorMessage={errors.actualPayoutAmount?.message}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'actualPayoutAmount'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </LayoutGrid>
        <Divider />
        <LayoutGrid
          container
          spacing={3}
          breakPoints={{ xs: 12, sm: 6 }}
          justifyContent={'space-between'}
          alignItems={'center'}
        >
          <Typography variant="label">Actual Payout Date</Typography>
          <FieldWrapper
            fieldId={'actualPayoutDate'}
            label={''}
            error={!!errors.actualPayoutDate}
            disableHelperText
            errorMessage={errors.actualPayoutDate?.message}
            renderField={(error, id) => (
              <DatePickerField
                id={id}
                control={control}
                name={'actualPayoutDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
              />
            )}
          />
        </LayoutGrid>
      </Stack>
    </BaseDrawer>
  );
};
