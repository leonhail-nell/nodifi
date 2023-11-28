import { CurrencyField, FieldWrapper } from '@/components';
import { ServiceabilityCalculatorFormWrapperSchemaType } from '@/features/serviceabilityCalculator/ServiceabilityCalculator/ServiceabilityCalculator.schema';
import Info from '@mui/icons-material/Info';
import { Box, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const IncomeForm = ({
  hasSecondApplicant,
  hasNonBorrowingSpouse,
}: {
  hasSecondApplicant: boolean;
  hasNonBorrowingSpouse: boolean;
}) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<ServiceabilityCalculatorFormWrapperSchemaType>();

  return (
    <>
      <Box marginBottom={2}>
        <Typography gutterBottom variant="h4" component="h4">
          Income
        </Typography>
      </Box>
      <Box
        display={'flex'}
        gap={2}
        sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}
        width={hasSecondApplicant || hasNonBorrowingSpouse ? {} : { xs: '100%', md: '50%' }}
        paddingRight={hasSecondApplicant || hasNonBorrowingSpouse ? {} : { xs: 0, md: 1 }}
      >
        <FieldWrapper
          fieldId="netMonthlyTotalIncomePrimaryApplicant"
          label=""
          error={!!errors.netMonthlyTotalIncomePrimaryApplicant}
          errorMessage={errors.netMonthlyTotalIncomePrimaryApplicant?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Net Monthly (primary applicant)
                </Typography>
              </Box>
              <CurrencyField
                id="netMonthlyTotalIncomePrimaryApplicantField"
                fullWidth
                sx={{ flexGrow: 1 }}
                {...register('netMonthlyTotalIncomePrimaryApplicant')}
                error={!!errors.netMonthlyTotalIncomePrimaryApplicant}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </>
          )}
        ></FieldWrapper>
        {hasSecondApplicant && (
          <FieldWrapper
            fieldId="netMonthlyTotalIncomeSecondaryApplicant"
            error={!!errors.netMonthlyTotalIncomeSecondaryApplicant}
            errorMessage={errors.netMonthlyTotalIncomeSecondaryApplicant?.message}
            renderField={() => (
              <>
                <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                  <Typography variant="body1" component="span">
                    Net Monthly (secondary applicant)
                  </Typography>
                </Box>
                <CurrencyField
                  id="netMonthlyTotalIncomeSecondaryApplicantField"
                  fullWidth
                  sx={{ flexGrow: 1 }}
                  {...register('netMonthlyTotalIncomeSecondaryApplicant')}
                  error={!!errors.netMonthlyTotalIncomeSecondaryApplicant}
                  currencyOptions={{
                    min: 0,
                    precision: 0,
                    thousandSeparator: '',
                  }}
                />
              </>
            )}
          ></FieldWrapper>
        )}
        {hasNonBorrowingSpouse && (
          <FieldWrapper
            fieldId="netMonthlyTotalIncomeNonBorrowingSpouse"
            error={!!errors.netMonthlyTotalIncomeNonBorrowingSpouse}
            errorMessage={errors.netMonthlyTotalIncomeNonBorrowingSpouse?.message}
            renderField={() => (
              <>
                <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                  <Typography variant="body1" component="span">
                    Net Monthly (non-borrowing spouse)
                  </Typography>
                  <Tooltip placement="top" title="The combined after-tax monthly income for the non-borrowing spouse">
                    <Info color="info" />
                  </Tooltip>
                </Box>
                <CurrencyField
                  id="netMonthlyTotalIncomeNonBorrowingSpouseField"
                  fullWidth
                  sx={{ flexGrow: 1 }}
                  {...register('netMonthlyTotalIncomeNonBorrowingSpouse')}
                  error={!!errors.netMonthlyTotalIncomeNonBorrowingSpouse}
                  currencyOptions={{
                    min: 0,
                    precision: 0,
                    thousandSeparator: '',
                  }}
                />
              </>
            )}
          ></FieldWrapper>
        )}
      </Box>
    </>
  );
};
