import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Autocomplete, Divider, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { Modal, expensesFrequencyOptions, situationOptions } from '../../../constants';
import { useDeleteAccommodationExpenses, useEditAccommodationExpenses, useModal } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditAccommodationExpensesFormSchemaType, editAccommodationExpensesFormSchema } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export const EditAccommodationExpensesDrawer = ({
  assignedTo = [],
  applicants = [],
  expense,
}: {
  assignedTo?: string[];
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  expense?: App.ApplicationForms.Expenses.Data.Responses.ExpenseData;
}) => {
  const [, close, isOpen] = useModal(Modal.EditAccommodationExpenses);
  const { application } = useParams();
  const { addNotification } = useNotifications();
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.DeleteDialog);

  const {
    control,
    handleSubmit,
    formState: { errors },
  } = useForm<EditAccommodationExpensesFormSchemaType>({
    defaultValues: {
      kind: null,
      people: assignedTo,
      paymentAmount: '',
      paymentFrequency: null,
    },
    mode: 'onBlur',
    resolver: zodResolver(editAccommodationExpensesFormSchema),
    values: {
      kind: expense?.kind.id ?? null,
      people: expense?.assignedPeople.map((p) => p.id) ?? [],
      paymentAmount: expense?.amount.currency ?? '',
      paymentFrequency: expense?.frequency ?? null,
    },
  });
  const { mutate: editAccommodationExpenses, isLoading: editAccommodationExpensesIsLoading } =
    useEditAccommodationExpenses();

  const { mutate: deleteAccommodationExpenses } = useDeleteAccommodationExpenses();

  const showAssignTo = useMemo(() => applicants && applicants.length > 1, [applicants]);

  const handleDelete = useCallback(() => {
    if (!application || !expense?.id) return;

    deleteAccommodationExpenses(
      { application, expense: expense.id },
      {
        onSuccess: close,
        onError: () => addNotification({ title: 'Failed to delete accommodation expenses', severity: 'error' }),
      }
    );
  }, [application, expense?.id, close, deleteAccommodationExpenses, addNotification]);

  const handleSave = useCallback(() => {
    if (!application || !expense?.id) return;

    handleSubmit(
      (formData) => {
        editAccommodationExpenses(
          {
            application,
            expense: expense.id,
            data: {
              kind: formData.kind,
              paymentAmount: formData.paymentAmount,
              paymentFrequency: formData.paymentFrequency,
              people: formData.people,
            },
          },
          {
            onSuccess: close,
            onError: () => addNotification({ title: 'Failed to update accommodation expenses', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [application, expense?.id, handleSubmit, editAccommodationExpenses, close, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      onClose={close}
      title={'Edit Accommodation Expenses'}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: editAccommodationExpensesIsLoading,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
      tertiaryAction={{
        text: 'Delete',
        onClick: openDeleteDialog,
        buttonProps: {
          variant: 'text',
          color: 'error',
        },
        icon: DeleteOutlined,
      }}
    >
      <Stack>
        <FieldWrapper
          label="Address"
          fieldId="address"
          renderField={() => <TextField disabled value={expense?.address?.fullAddress} />}
        />

        <FieldWrapper
          label="Situation"
          fieldId="situation"
          renderField={(error) => (
            <Controller
              control={control}
              name={'kind'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'situation'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={situationOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={situationOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <Divider />

        <Typography variant="h4" marginTop={2} marginBottom={1}>
          Expense Details
        </Typography>

        {showAssignTo && (
          <FieldWrapper
            label="Assigned to"
            fieldId="assignedTo"
            error={!!errors.people}
            errorMessage={errors.people?.message}
            renderField={() => (
              <CheckButtonField control={control} name={'people'}>
                {applicants.map((applicant) => (
                  <CheckButton
                    fullWidth
                    key={applicant.entity.id}
                    title={applicant.entity.name}
                    subtitle={applicant.kind.name}
                    value={applicant.entity.id}
                  />
                ))}
              </CheckButtonField>
            )}
          />
        )}

        <FieldWrapper
          label="Payment Amount"
          fieldId="paymentAmount"
          renderField={() => (
            <CurrencyField id="paymentAmount" name="paymentAmount" control={control} decimalScale={2} />
          )}
        />

        <FieldWrapper
          label="Payment Frequency"
          fieldId="paymentFrequency"
          renderField={(error) => (
            <Controller
              control={control}
              name={'paymentFrequency'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'paymentFrequency'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={expensesFrequencyOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={expensesFrequencyOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <DeleteDialog
          open={isDeleteDialogOpen}
          title={'Delete Expense?'}
          description={'Are you sure you want to delete this expense from the linked address?'}
          onDelete={() => {
            handleDelete();
            closeDeleteDialog();
          }}
          onClose={closeDeleteDialog}
          onCancel={closeDeleteDialog}
        />
      </Stack>
    </BaseDrawer>
  );
};
