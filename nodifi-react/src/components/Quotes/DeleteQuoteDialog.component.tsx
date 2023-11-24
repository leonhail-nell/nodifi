import { DeleteForever, WarningAmber } from '@mui/icons-material';
import { Box, Button, Stack, Typography } from '@mui/material';
import Dialog from '@mui/material/Dialog';
import DialogActions from '@mui/material/DialogActions';
import DialogContent from '@mui/material/DialogContent';
import DialogContentText from '@mui/material/DialogContentText';

export const DeleteQuoteDialog = ({
  open,
  handleDelete,
  handleCancel,
  isTemplate = false,
}: {
  open: boolean;
  handleDelete: () => void;
  handleCancel: () => void;
  isTemplate?: boolean;
}) => {
  return (
    <Dialog
      open={open}
      onClose={handleCancel}
      aria-labelledby="alert-dialog-title"
      aria-describedby="alert-dialog-description"
    >
      <Typography padding={2} variant={'h4'}>
        Confirmation
      </Typography>
      <DialogContent>
        <Stack flexDirection={'row'}>
          <Box display={'flex'} justifyContent={'center'}>
            <WarningAmber fontSize={'large'} color={'error'}></WarningAmber>
          </Box>
          <DialogContentText id="alert-dialog-description" marginLeft={2}>
            Are you sure you want to delete the {isTemplate ? 'template' : 'quote'}?
          </DialogContentText>
        </Stack>
      </DialogContent>
      <DialogActions sx={{ padding: 2 }}>
        <Button onClick={handleCancel} color={'secondary'}>
          Cancel
        </Button>
        <Button onClick={handleDelete} color={'error'} variant={'contained'} startIcon={<DeleteForever />}>
          Delete
        </Button>
      </DialogActions>
    </Dialog>
  );
};
