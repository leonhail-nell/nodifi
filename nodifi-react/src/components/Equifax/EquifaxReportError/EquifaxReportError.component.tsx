import { CancelOutlined, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
export const EquifaxReportError = ({
  title,
  description,
  errorCode,
}: {
  title: string;
  description: string;
  errorCode: string;
}) => {
  return (
    <Stack spacing={3} justifyContent="center" alignItems="center" height={'100%'}>
      <CancelOutlined color="error" sx={{ fontSize: '44px' }} />
      <Stack alignItems="center">
        <Typography variant="body2">{title}</Typography>
        <Typography>{description}</Typography>
      </Stack>
      <Typography variant="small">{errorCode}</Typography>
      <Button variant="contained" sx={{ gap: 1 }}>
        <EditOutlined fontSize="small" />
        <Typography variant="button">Edit Request</Typography>
      </Button>
    </Stack>
  );
};
