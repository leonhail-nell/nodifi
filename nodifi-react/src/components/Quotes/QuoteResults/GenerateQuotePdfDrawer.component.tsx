import { FieldWrapper, GenerateQuotePdfDrawerProps, QuoteResultsTable } from '@/components';
import { Add, Close, SaveAsOutlined } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Box, Button, Drawer, IconButton, Stack, TextField, Typography } from '@mui/material';
import { useIsMutating } from '@tanstack/react-query';
import { isFunction } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';

export function GenerateQuotePdfDrawer({
  id,
  name,
  isSaved = false,
  results,
  open,
  setOpenState,
  onSave,
  onCancel,
}: GenerateQuotePdfDrawerProps) {
  const generateIsMutating = useIsMutating({ mutationKey: ['generateQuotePdf'] });
  const createIsMutating = useIsMutating({ mutationKey: ['createQuote'] });
  const [selectedLenders, setSelectedLenders] = useState<string[]>([]);
  const {
    formState: { errors },
    register,
    handleSubmit,
    reset,
  } = useForm<{ name: string }>({
    mode: 'onBlur',
    defaultValues: { name },
  });

  const handleSave = useCallback(
    async (data?: { name: string }) => {
      if (isFunction(onSave)) {
        await onSave(selectedLenders, data?.name, id);
      }
      setOpenState(false);
    },
    [setOpenState, onSave, id, selectedLenders]
  );

  const handleClickSave = useCallback(async () => {
    if (isSaved) {
      handleSave();
      return;
    }

    await handleSubmit(handleSave)();
  }, [handleSubmit, isSaved, handleSave]);

  const handleCancel = useCallback(() => {
    if (isFunction(onCancel)) {
      onCancel();
    }
    setOpenState(false);
    // Reset after animation has finished
    setTimeout(() => reset(), 250);
  }, [setOpenState, onCancel, reset]);

  const description = useMemo(() => {
    if (isSaved) {
      return 'Select your lenders to generate your PDF.';
    }
    return 'Enter your quote name below to save your quote and select your lenders to generate your PDF.';
  }, [isSaved]);

  return (
    <Drawer
      open={open}
      anchor={'right'}
      aria-labelledby="alert-dialog-title"
      aria-describedby="alert-dialog-description"
      ModalProps={{ onClose: () => setOpenState(false) }}
      PaperProps={{ sx: { overflow: 'hidden' } }}
    >
      <Box padding={3} display={'flex'} flexDirection={'column'} height={'100%'}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} marginBottom={3}>
          <Typography variant={'h3'}>Generate PDF</Typography>
          <IconButton onClick={() => setOpenState(false)}>
            <Close />
          </IconButton>
        </Stack>
        <Box sx={{ width: { xs: '100vw', md: '50vw' } }} flex={1}>
          <Typography marginBottom={2}>{description}</Typography>
          {!isSaved && (
            <Box marginBottom={2}>
              <FieldWrapper
                fieldId="name"
                label="Name"
                error={!!errors.name}
                errorMessage={errors.name?.message}
                renderField={(error) => (
                  <TextField
                    size={'small'}
                    {...register('name', {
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
        </Box>
        <Stack direction={'row'} justifyContent={'space-between'}>
          <Button onClick={handleCancel} color={'secondary'} disabled={!!generateIsMutating || !!createIsMutating}>
            Cancel
          </Button>
          <LoadingButton
            loading={!!generateIsMutating || !!createIsMutating}
            loadingPosition="start"
            startIcon={isSaved ? <Add /> : <SaveAsOutlined />}
            variant="contained"
            onClick={handleClickSave}
          >
            {isSaved ? 'Generate PDF' : 'Save & Generate PDF'}
          </LoadingButton>
        </Stack>
      </Box>
    </Drawer>
  );
}
