import { BaseDrawer, FieldWrapper, SaveQuoteDrawerProps } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/schemas';
import { Box, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const SaveQuoteDrawer = ({ onSave }: SaveQuoteDrawerProps) => {
  const [, closeSaveQuote, saveQuoteIsOpen] = useModal(Modal.QuoteResultsSaveQuote);
  const {
    formState: { errors },
    getValues,
    register,
  } = useFormContext<QuoteFormSchemaType>();

  return (
    <BaseDrawer
      title={'Save Quote'}
      open={saveQuoteIsOpen}
      onClose={closeSaveQuote}
      primaryAction={{
        text: 'Save',
        onClick: () => {
          onSave(getValues());
          closeSaveQuote();
        },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: closeSaveQuote,
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      <Box>
        <Typography marginBottom={2}>Save this quote so you can access it from the Quotes section.</Typography>
        <FieldWrapper
          fieldId="name"
          label="Quote Name"
          error={!!errors.templateDetails?.name}
          errorMessage={errors.templateDetails?.message}
          renderField={(error) => (
            <TextField
              {...register('templateDetails.name', {
                required: 'Name is required',
                maxLength: { value: 32, message: 'Max length is 32 characters' },
              })}
              id="name"
              error={error}
            />
          )}
        ></FieldWrapper>
      </Box>
    </BaseDrawer>
  );
};
