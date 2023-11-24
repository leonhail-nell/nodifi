import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  EditApplicantSituationDrawerProps,
} from '@/components';
import { QuoteFormSchemaType } from '@/pages';
import { Close } from '@mui/icons-material';
import { Box, Button, Drawer, IconButton, Stack, Typography } from '@mui/material';
import { isFunction } from 'lodash';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';

export function EditApplicantSituationDrawer({
  open,
  setOpenState,
  onCancel,
  onSave,
  isForBusiness = false,
}: EditApplicantSituationDrawerProps) {
  const { getValues } = useFormContext<QuoteFormSchemaType>();

  const handleCancel = useCallback(() => {
    if (isFunction(onCancel)) {
      onCancel();
    }
    setOpenState(false);
  }, [setOpenState, onCancel]);

  const handleSave = useCallback(() => {
    if (isFunction(onSave)) {
      onSave(getValues());
    }
    setOpenState(false);
  }, [setOpenState, onSave, getValues]);

  return (
    <Drawer
      open={open}
      anchor={'right'}
      aria-labelledby="alert-dialog-title"
      aria-describedby="alert-dialog-description"
      ModalProps={{ onClose: () => setOpenState(false) }}
    >
      <Box padding={3} display={'flex'} flexDirection={'column'} height={'100%'}>
        <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} marginBottom={3}>
          <Typography variant={'h3'}>Applicant Situation</Typography>
          <IconButton onClick={() => setOpenState(false)}>
            <Close />
          </IconButton>
        </Stack>
        <Box sx={{ width: { xs: '100vw', md: '50vw' } }} flex={1}>
          {isForBusiness ? <ApplicantSituationFormCommercial /> : <ApplicantSituationForm />}
        </Box>
        <Stack direction={'row'} justifyContent={'space-between'}>
          <Button onClick={handleCancel} color={'secondary'}>
            Cancel
          </Button>
          <Button onClick={handleSave} variant={'contained'}>
            Save
          </Button>
        </Stack>
      </Box>
    </Drawer>
  );
}
