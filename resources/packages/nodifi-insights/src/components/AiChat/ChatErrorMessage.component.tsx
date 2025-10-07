import WarningAmber from '@mui/icons-material/WarningAmber';
import { Box, Button, Link, Stack, Typography } from '@mui/material';

type ChatErrorMessageProps = {
  onRetry: () => void;
};

export const ChatErrorMessage = ({ onRetry }: ChatErrorMessageProps) => {
  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'center'} alignItems={'center'} spacing={1}>
        <WarningAmber color={'error'} />

        <Typography color={'error'}>
          Oops, something went wrong. Please try your request again or if the issue persists{' '}
          <Link color={'error'}>submit a bug report</Link>.
        </Typography>
      </Stack>

      <Box textAlign={'right'} onClick={onRetry}>
        <Button variant={'text'} size={'small'}>
          Re-Send Message
        </Button>
      </Box>
    </Stack>
  );
};
