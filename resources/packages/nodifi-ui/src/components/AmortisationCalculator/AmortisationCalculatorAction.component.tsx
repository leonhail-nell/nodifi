import { Alert, Box, Button, Stack } from '@mui/material';

type AmortisationCalculatorActionProps = {
  onClick: () => void;
  showWarning?: boolean;
  showError?: boolean;
};

export const AmortisationCalculatorAction = ({
  showWarning = false,
  showError = false,
  onClick,
}: AmortisationCalculatorActionProps) => {
  return (
    <Stack spacing={2}>
      <Stack direction={'row'} spacing={2}>
        <Box flex={1} minHeight={48}>
          {showWarning && (
            <Alert severity="warning" sx={{ width: '100%' }}>
              One or more values have changed, please re-calculate to update the summary and repayment schedule.
            </Alert>
          )}
        </Box>

        <Button variant={'contained'} onClick={onClick}>
          Calculate
        </Button>
      </Stack>

      {showError && <Alert severity="error">There are errors with the configuration, please check the fields.</Alert>}
    </Stack>
  );
};
