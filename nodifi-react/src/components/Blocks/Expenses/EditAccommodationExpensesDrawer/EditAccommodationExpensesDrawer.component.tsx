import { BaseDrawer, CheckButton, CurrencyField, FieldWrapper } from '@/components';
import { Modal, expensesFrequencyOptions, situationOptions } from '@/constants';
import { useModal } from '@/hooks';
import { Divider, MenuItem, Select, Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';

export const EditAccommodationExpensesDrawer = () => {
  const [, close, isOpen] = useModal(Modal.EditAccommodationExpenses);
  const methods = useForm<{
    paymentAmount: string;
    paymentFrequency: string;
  }>();

  const handleSave = useCallback(() => {}, []);

  return (
    <BaseDrawer
      open={isOpen}
      onClose={close}
      title={'Edit Accommodation Expenses'}
      primaryAction={{
        text: 'Save',
        onClick: () => {
          handleSave();
          close();
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
    >
      <Stack>
        <FieldWrapper label="Address" fieldId="address" renderField={() => <TextField disabled />} />

        <FieldWrapper
          label="Situation"
          fieldId="situation"
          renderField={() => (
            <Select inputProps={{ id: 'paymentFrequency' }}>
              {situationOptions.map((option) => (
                <MenuItem key={option.value} value={option.value}>
                  {option.label}
                </MenuItem>
              ))}
            </Select>
          )}
        />

        <Divider />

        <Typography variant="h4" marginTop={2} marginBottom={1}>
          Expense Details
        </Typography>

        <FieldWrapper
          label="Assigned to"
          fieldId="assignedTo"
          renderField={() => (
            <Stack flexDirection={'row'} spacing={2}>
              <CheckButton title="John Smith" subtitle="Applicant" flexGrow={1} />
              <CheckButton title="Jane Smith" subtitle="Non Borrowing Spouse" flexGrow={1} />
            </Stack>
          )}
        />

        <FieldWrapper
          label="Payment Amount"
          fieldId="paymentAmount"
          renderField={() => (
            <CurrencyField id="paymentAmount" name="paymentAmount" control={methods.control} decimalScale={2} />
          )}
        />

        <FieldWrapper
          label="Payment Frequency"
          fieldId="paymentFrequency"
          renderField={() => (
            <Select inputProps={{ id: 'paymentFrequency' }}>
              {expensesFrequencyOptions.map((option) => (
                <MenuItem key={option.value} value={option.value}>
                  {option.label}
                </MenuItem>
              ))}
            </Select>
          )}
        />
      </Stack>
    </BaseDrawer>
  );
};
