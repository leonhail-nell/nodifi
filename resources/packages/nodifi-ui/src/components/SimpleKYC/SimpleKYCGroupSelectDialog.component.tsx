import {
  Autocomplete,
  Box,
  Button,
  Dialog,
  DialogActions,
  DialogContent,
  DialogContentText,
  DialogTitle,
  Stack,
  TextField,
  Typography,
} from '@mui/material';

interface SimpleKYCGroupSelectDialogProps {
  dialog: boolean;
  groups: App.Data.Groups.GroupData[];
  onSelect: (group: App.Data.Groups.GroupData) => void;
  onClose: () => void;
}

export const SimpleKYCGroupSelectDialog = ({ dialog, groups, onSelect, onClose }: SimpleKYCGroupSelectDialogProps) => {
  return (
    <Dialog open={dialog} onClose={onClose}>
      <DialogTitle variant="h2">Select Application Group</DialogTitle>
      <DialogContent>
        <DialogContentText variant="body1" marginBottom={3}>
          Which group do you want to assign this application to?
        </DialogContentText>
        <Autocomplete
          options={groups}
          autoHighlight
          getOptionLabel={(group) => group.name}
          disableClearable
          onChange={(_, data) => {
            onSelect(data);
          }}
          renderOption={(props, group) => (
            <Box component="li" {...props}>
              <Stack>
                <Typography variant="body1">{group.name}</Typography>
                <Typography variant="small">{group.slug}</Typography>
              </Stack>
            </Box>
          )}
          renderInput={(params) => (
            <TextField
              {...params}
              inputProps={{
                ...params.inputProps,
              }}
            />
          )}
        />
      </DialogContent>
      <DialogActions sx={{ paddingX: 3, paddingBottom: 3, paddingTop: 0 }}>
        <Button onClick={onClose}>Cancel</Button>
      </DialogActions>
    </Dialog>
  );
};
