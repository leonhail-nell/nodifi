import { CurrencyField, FieldWrapper } from '@/components';
import { ServiceabilityCalculatorFormWrapperSchemaType } from '@/features/serviceabilityCalculator/ServiceabilityCalculator/ServiceabilityCalculator.schema';
import Info from '@mui/icons-material/Info';
import { Box, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const MonthlyCommitmentForm = () => {
  const {
    formState: { errors },
    register,
  } = useFormContext<ServiceabilityCalculatorFormWrapperSchemaType>();

  return (
    <>
      <Box marginBottom={2}>
        <Typography gutterBottom variant="h4" component="h4">
          New Loan
        </Typography>
      </Box>
      <Box width={{ xs: '100%', md: '50%' }} paddingRight={{ xs: 0, md: 1 }}>
        <FieldWrapper
          fieldId="newCommitmentMonthlyPayment"
          label=""
          error={!!errors.newCommitmentMonthlyPayment}
          errorMessage={errors.newCommitmentMonthlyPayment?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  New Payment Estimate
                </Typography>
                <Tooltip placement="top" title="This is an estimate of the monthly repayment of the new loan.">
                  <Info color="info" />
                </Tooltip>
              </Box>

              <CurrencyField
                id="newCommitmentMonthlyPaymentField"
                fullWidth
                {...register('newCommitmentMonthlyPayment')}
                sx={{ flexGrow: 1 }}
                error={!!errors.newCommitmentMonthlyPayment}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </>
          )}
        ></FieldWrapper>
      </Box>
    </>
  );
};
