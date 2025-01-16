import CancelOutlined from '@mui/icons-material/CancelOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import { Button, ButtonProps, Stack, Typography } from '@mui/material';

export interface EquifaxReportErrorProps extends App.Equifax.Data.Responses.FailedEquifaxData {
  equifaxId?: string;
  buttonProps?: ButtonProps;
}

export const EquifaxReportError = ({ title, message, code, equifaxId, buttonProps }: EquifaxReportErrorProps) => {
  return (
    <Stack spacing={3} justifyContent="center" alignItems="center" flexGrow={1} alignSelf="center">
      <CancelOutlined color="error" sx={{ fontSize: '44px' }} />
      <Stack alignItems="center">
        <Typography variant="body2">{title}</Typography>
        <Typography maxWidth={800} textAlign="center">
          {message}
        </Typography>
      </Stack>
      <Stack alignItems="center" spacing={1}>
        <Typography variant="small">{code}</Typography>
        {equifaxId && <Typography variant="small">Request ID: {equifaxId}</Typography>}
      </Stack>
      <Button variant="contained" sx={{ gap: 1 }} {...buttonProps}>
        <EditOutlined fontSize="small" />
        <Typography variant="button">Edit Request</Typography>
      </Button>
    </Stack>
  );
};
