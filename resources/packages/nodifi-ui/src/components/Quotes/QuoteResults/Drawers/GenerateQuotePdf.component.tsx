import { BaseDrawer, FieldWrapper, GenerateQuotePdfDrawerProps, QuoteResultsTable } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/schemas';
import Add from '@mui/icons-material/Add';
import SaveAsOutlined from '@mui/icons-material/SaveAsOutlined';
import { Box, TextField, Typography } from '@mui/material';
import { useIsMutating } from '@tanstack/react-query';
import { useCallback, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export function GenerateQuotePdfDrawer({ id, isSaved = false, results, onSave }: GenerateQuotePdfDrawerProps) {
  const [, closeGenerateQuotePdf, generateQuotePdfIsOpen] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const isMutating = useIsMutating();
  const [selectedLenders, setSelectedLenders] = useState<string[]>([]);
  const {
    formState: { errors },
    register,
    handleSubmit,
    reset,
  } = useFormContext<QuoteFormSchemaType>();

  const handleSave = useCallback(
    async (data?: QuoteFormSchemaType) => {
      await onSave(selectedLenders, data?.templateDetails.name, id, data);
    },
    [onSave, selectedLenders, id]
  );

  const handleClickSave = useCallback(async () => {
    await handleSubmit(handleSave, (errors) => console.error('Form errors: ', errors))();

    closeGenerateQuotePdf();
  }, [handleSubmit, handleSave, closeGenerateQuotePdf]);

  const handleCancel = useCallback(() => {
    closeGenerateQuotePdf();
    // Reset after animation has finished
    setTimeout(() => reset(), 250);
  }, [closeGenerateQuotePdf, reset]);

  const description = useMemo(() => {
    if (isSaved) {
      return 'Select your lenders to generate your PDF.';
    }
    return 'Enter your quote name below to save your quote and select your lenders to generate your PDF.';
  }, [isSaved]);

  return (
    <BaseDrawer
      title={'Generate PDF'}
      open={generateQuotePdfIsOpen}
      onClose={closeGenerateQuotePdf}
      primaryAction={{
        text: isSaved ? 'Generate PDF' : 'Save & Generate PDF',
        onClick: handleClickSave,
        buttonProps: {
          loadingPosition: 'start',
          loading: !!isMutating,
          startIcon: isSaved ? <Add /> : <SaveAsOutlined />,
        },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: handleCancel,
        buttonProps: {
          variant: 'light',
          disabled: !!isMutating,
        },
      }}
    >
      <Typography marginBottom={2}>{description}</Typography>
      {!isSaved && (
        <Box marginBottom={2}>
          <FieldWrapper
            fieldId="name"
            label="Name"
            error={!!errors.templateDetails?.name}
            errorMessage={errors.templateDetails?.name?.message}
            renderField={(error) => (
              <TextField
                size={'small'}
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
      )}
      <QuoteResultsTable selectable results={results} onChange={setSelectedLenders} />
    </BaseDrawer>
  );
}
