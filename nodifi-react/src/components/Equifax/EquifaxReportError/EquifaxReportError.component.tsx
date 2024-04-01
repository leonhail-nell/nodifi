import { CancelOutlined, EditOutlined } from '@mui/icons-material';
import { Button, ButtonProps, Stack, Typography } from '@mui/material';

export interface EquifaxReportErrorProps extends App.Equifax.Data.ScoreSeeker.Responses.FailedScoreData {
  buttonProps?: ButtonProps;
}

export const EquifaxReportError = ({ title, message, code, buttonProps }: EquifaxReportErrorProps) => {
  return (
    <Stack spacing={3} justifyContent="center" alignItems="center" height={'100%'}>
      <CancelOutlined color="error" sx={{ fontSize: '44px' }} />
      <Stack alignItems="center">
        <Typography variant="body2">{title}</Typography>
        <Typography maxWidth={800} textAlign={'center'}>
          {message}
        </Typography>
      </Stack>
      <Typography variant="small">{code}</Typography>
      <Button variant="contained" sx={{ gap: 1 }} {...buttonProps}>
        <EditOutlined fontSize="small" />
        <Typography variant="button">Edit Request</Typography>
      </Button>
    </Stack>
  );
};
