import { Alert, Box, Button, Stack } from '@mui/material';
import { t } from '@nodifi/i18n';
import isEmpty from 'lodash/isEmpty';
import { Control, useFormState } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type AmortisationCalculatorActionProps = {
  onClick: () => void;
  errorMessage?: string;
  showError?: boolean;
  isLoading?: boolean;
  control: Control<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorAction = ({
  isLoading,
  control,
  errorMessage = t('validationError', { ns: 'amortisationCalculator' }),
  showError = false,
  onClick,
}: AmortisationCalculatorActionProps) => {
  const { isDirty, errors } = useFormState({ control });

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} spacing={2}>
        <Box flex={1} minHeight={48}>
          {isDirty && (
            <Alert severity="warning" sx={{ width: '100%' }}>
              One or more values have changed, please re-calculate to update the summary and repayment schedule.
            </Alert>
          )}
        </Box>

        <Button variant={'contained'} loading={isLoading} onClick={onClick}>
          Calculate
        </Button>
      </Stack>

      {(!isEmpty(errors) || showError) && <Alert severity="error">{errorMessage}</Alert>}
    </Stack>
  );
};
