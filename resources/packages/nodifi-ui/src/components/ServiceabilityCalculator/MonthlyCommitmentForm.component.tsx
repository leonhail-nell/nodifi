import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Box, Stack, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { MAX_QUOTABLE_VALUE } from '../../constants';
import { ServiceabilityCalculatorSchemaType } from '../../schemas';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const MonthlyCommitmentForm = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<ServiceabilityCalculatorSchemaType>();

  return (
    <Stack direction="column" mb={2}>
      <Typography gutterBottom variant="h4" component="h4">
        New Loan
      </Typography>

      <Stack
        direction="row"
        justifyContent="space-between"
        alignItems="end"
        spacing={2}
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <Box sx={{ width: { xs: '100%', sm: '50%' } }} pr={{ xs: 0, sm: 1 }}>
          <FieldWrapper
            fieldId="newCommitmentMonthlyPayment"
            label=""
            error={!!errors.newCommitmentMonthlyPayment}
            errorMessage={errors.newCommitmentMonthlyPayment?.message}
            renderField={(error) => (
              <Stack direction="column" spacing={1}>
                <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                  <Typography variant="body1">New Payment Estimate</Typography>
                  <Tooltip placement="top" title="This is an estimate of the monthly repayment of the new loan.">
                    <InfoOutlined color="info" fontSize="small" />
                  </Tooltip>
                </Stack>

                <CurrencyField
                  id="newCommitmentMonthlyPaymentField"
                  fullWidth
                  control={control}
                  name={'newCommitmentMonthlyPayment'}
                  sx={{ flexGrow: 1 }}
                  error={error}
                  thousandSeparator={''}
                  decimalScale={2}
                  maxValue={MAX_QUOTABLE_VALUE}
                />
              </Stack>
            )}
          ></FieldWrapper>
        </Box>
      </Stack>
    </Stack>
  );
};
