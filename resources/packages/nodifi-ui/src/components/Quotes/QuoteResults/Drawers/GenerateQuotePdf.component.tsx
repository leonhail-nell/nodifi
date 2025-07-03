import { Box, TextField } from '@mui/material';
import { useIsMutating } from '@tanstack/react-query';
import { useCallback, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { QuoteFormSchemaType } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { QuotePdfResultsTable } from '../QuotePdfResultsTable.component';

export interface GenerateQuotePdfDrawerProps {
  id?: string;
  name?: string;
  isSaved: boolean;
  results?: App.Data.Quotes.ResultData[];
  onSave: (lenders: string[], name?: string, id?: string, data?: QuoteFormSchemaType) => Promise<void> | void;
}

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
      return 'Select the lenders to include in the export.';
    }
    return 'Enter your quote name below to save your quote and select your lenders to generate your PDF.';
  }, [isSaved]);

  return (
    <BaseDrawer
      title={'Generate PDF'}
      description={description}
      open={generateQuotePdfIsOpen}
      onClose={closeGenerateQuotePdf}
      disableContentPadding
      primaryAction={{
        text: isSaved ? 'Generate PDF' : 'Save & Generate PDF',
        onClick: handleClickSave,
        buttonProps: {
          loadingPosition: 'start',
          loading: !!isMutating,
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
      <QuotePdfResultsTable results={results} onChange={setSelectedLenders} />
    </BaseDrawer>
  );
}
