import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Box, Stack, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { MAX_QUOTABLE_VALUE } from '../../constants';
import { ServiceabilityCalculatorSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const IncomeForm = ({
  hasSecondApplicant,
  hasNonBorrowingSpouse,
}: {
  hasSecondApplicant: boolean;
  hasNonBorrowingSpouse: boolean;
}) => {
  const {
    formState: { errors },
    control,
  } = useFormContext<ServiceabilityCalculatorSchemaType>();

  return (
    <Stack direction="column" mb={2}>
      <Typography gutterBottom variant="h4" component="h4">
        Income
      </Typography>
      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId="netMonthlyTotalIncomePrimaryApplicant"
          label=""
          error={!!errors.netMonthlyTotalIncomePrimaryApplicant}
          errorMessage={errors.netMonthlyTotalIncomePrimaryApplicant?.message}
          renderField={(error) => (
            <Stack direction="column" spacing={1}>
              <Typography variant="body1">
                Net Monthly (Primary Applicant)
                <Box component="span" sx={(theme) => ({ color: theme.palette.error.main })}>
                  *
                </Box>
              </Typography>
              <CurrencyField
                id="netMonthlyTotalIncomePrimaryApplicantField"
                fullWidth
                sx={{ flexGrow: 1 }}
                control={control}
                name={'netMonthlyTotalIncomePrimaryApplicant'}
                error={error}
                thousandSeparator={''}
                decimalScale={2}
                maxValue={MAX_QUOTABLE_VALUE}
              />
            </Stack>
          )}
        ></FieldWrapper>
        {hasSecondApplicant && (
          <FieldWrapper
            fieldId="netMonthlyTotalIncomeSecondaryApplicant"
            error={!!errors.netMonthlyTotalIncomeSecondaryApplicant}
            errorMessage={errors.netMonthlyTotalIncomeSecondaryApplicant?.message}
            renderField={(error) => (
              <Stack direction="column" spacing={1}>
                <Typography variant="body1">Net Monthly (Secondary Applicant)</Typography>
                <CurrencyField
                  id="netMonthlyTotalIncomeSecondaryApplicantField"
                  fullWidth
                  sx={{ flexGrow: 1 }}
                  control={control}
                  name={'netMonthlyTotalIncomeSecondaryApplicant'}
                  error={error}
                  thousandSeparator={''}
                  decimalScale={2}
                  maxValue={MAX_QUOTABLE_VALUE}
                />
              </Stack>
            )}
          ></FieldWrapper>
        )}
        {hasNonBorrowingSpouse && (
          <FieldWrapper
            fieldId="netMonthlyTotalIncomeNonBorrowingSpouse"
            error={!!errors.netMonthlyTotalIncomeNonBorrowingSpouse}
            errorMessage={errors.netMonthlyTotalIncomeNonBorrowingSpouse?.message}
            renderField={(error) => (
              <Stack direction="column" spacing={1}>
                <Stack direction="row" spacing={1} alignItems="center" justifyContent="space-between">
                  <Typography variant="body1">Net Monthly (Non-Borrowing Spouse)</Typography>
                  <Tooltip placement="top" title="The combined after-tax monthly income for the non-borrowing spouse">
                    <InfoOutlined color="info" fontSize="small" />
                  </Tooltip>
                </Stack>
                <CurrencyField
                  id="netMonthlyTotalIncomeNonBorrowingSpouseField"
                  fullWidth
                  sx={{ flexGrow: 1 }}
                  control={control}
                  name={'netMonthlyTotalIncomeNonBorrowingSpouse'}
                  error={error}
                  thousandSeparator={''}
                  decimalScale={2}
                  maxValue={MAX_QUOTABLE_VALUE}
                />
              </Stack>
            )}
          ></FieldWrapper>
        )}
      </LayoutGrid>
    </Stack>
  );
};
