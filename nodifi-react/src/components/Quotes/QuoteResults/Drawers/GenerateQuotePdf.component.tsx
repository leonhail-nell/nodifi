import { BaseDrawer, FieldWrapper, GenerateQuotePdfDrawerProps, QuoteResultsTable } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType } from '@/pages';
import { Add, SaveAsOutlined } from '@mui/icons-material';
import { Box, TextField, Typography } from '@mui/material';
import { useIsMutating } from '@tanstack/react-query';
import { useCallback, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export function GenerateQuotePdfDrawer({ id, isSaved = false, results, onSave }: GenerateQuotePdfDrawerProps) {
  const [, closeGenerateQuotePdf, generateQuotePdfIsOpen] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const generateIsMutating = useIsMutating({ mutationKey: ['generateQuotePdf'] });
  const createIsMutating = useIsMutating({ mutationKey: ['createQuote'] });
  const [selectedLenders, setSelectedLenders] = useState<string[]>([]);
  const {
    formState: { errors },
    register,
    handleSubmit,
    reset,
  } = useFormContext<QuoteFormSchemaType>();

  const handleSave = useCallback(
    async (data?: QuoteFormSchemaType) => {
      if (onSave) {
        await onSave(selectedLenders, data?.templateDetails.name, id);
      }
      closeGenerateQuotePdf();
    },
    [closeGenerateQuotePdf, onSave, id, selectedLenders]
  );

  const handleClickSave = useCallback(async () => {
    if (isSaved) {
      handleSave();
      return;
    }

    await handleSubmit(handleSave)();
  }, [handleSubmit, isSaved, handleSave]);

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
          loading: !!generateIsMutating || !!createIsMutating,
          startIcon: isSaved ? <Add /> : <SaveAsOutlined />,
        },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: handleCancel,
        buttonProps: {
          variant: 'light',
          disabled: !!generateIsMutating || !!createIsMutating,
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
      <QuoteResultsTable maxHeight={550} selectable results={results} onChange={setSelectedLenders} />
    </BaseDrawer>
  );
}
