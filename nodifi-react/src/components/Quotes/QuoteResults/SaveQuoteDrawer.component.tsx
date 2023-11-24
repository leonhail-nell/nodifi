import { FieldWrapper, SaveQuoteDrawerProps } from '@/components';
import { QuoteFormSchemaType } from '@/pages';
import { Close } from '@mui/icons-material';
import { Box, Button, Drawer, IconButton, Stack, TextField, Typography } from '@mui/material';
import { isFunction } from 'lodash';
import { useCallback } from 'react';
import { useForm, useFormContext } from 'react-hook-form';

export function SaveQuoteDrawer({ name, open, setOpenState, onSave, onCancel }: SaveQuoteDrawerProps) {
  const { getValues: getValuesContext } = useFormContext<QuoteFormSchemaType>();
  const {
    formState: { errors },
    register,
    handleSubmit,
    reset,
  } = useForm<{ name: string }>({
    mode: 'onBlur',
    defaultValues: { name },
  });

  const handleCancel = useCallback(() => {
    if (isFunction(onCancel)) {
      onCancel();
    }
    setOpenState(false);
    // Reset after animation has finished
    setTimeout(() => reset(), 250);
  }, [setOpenState, onCancel, reset]);

  const handleSave = useCallback(
    (data: { name: string }) => {
      if (isFunction(onSave)) {
        onSave({
          ...getValuesContext(),
          templateDetails: {
            name: data.name,
            description: '',
          },
        });
      }
      setOpenState(false);
    },
    [setOpenState, onSave, getValuesContext]
  );

  const handleClickSave = useCallback(async () => {
    handleSubmit(handleSave)();
  }, [handleSubmit, handleSave]);

  return (
    <Drawer
      open={open}
      anchor={'right'}
      aria-labelledby="alert-dialog-title"
      aria-describedby="alert-dialog-description"
      sx={{ minWidth: '50vw' }}
      ModalProps={{ onClose: () => setOpenState(false) }}
      PaperProps={{ sx: { overflow: 'hidden' } }}
    >
      <Box padding={3} display={'flex'} flexDirection={'column'} height={'100%'}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} marginBottom={3}>
          <Typography variant={'h3'}>Save Quote</Typography>
          <IconButton onClick={() => setOpenState(false)}>
            <Close />
          </IconButton>
        </Stack>
        <Box minWidth={'50vw'} flex={1}>
          <Typography marginBottom={2}>Save this quote so you can access it from the Quotes section.</Typography>
          <FieldWrapper
            fieldId="name"
            label="Name"
            error={!!errors.name}
            errorMessage={errors.name?.message}
            renderField={(error) => (
              <TextField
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
        <Stack direction={'row'} justifyContent={'space-between'}>
          <Button onClick={handleCancel} color={'secondary'}>
            Cancel
          </Button>
          <Button onClick={handleClickSave} variant={'contained'}>
            Save
          </Button>
        </Stack>
      </Box>
    </Drawer>
  );
}
