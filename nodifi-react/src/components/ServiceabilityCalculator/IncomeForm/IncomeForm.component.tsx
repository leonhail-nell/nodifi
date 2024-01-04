import { CurrencyField, FieldWrapper } from '@/components';
import { ServiceabilityCalculatorSchemaType } from '@/features';
import { InfoOutlined } from '@mui/icons-material';
import { Stack, Tooltip, Typography } from '@mui/material';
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
    control,
  } = useFormContext<ServiceabilityCalculatorSchemaType>();

  return (
    <Stack direction="column" mb={2}>
      <Typography gutterBottom variant="h4" component="h4">
        Income
      </Typography>

      <Stack
        direction="row"
        justifyContent="space-between"
        alignItems="end"
        spacing={2}
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <FieldWrapper
          fieldId="netMonthlyTotalIncomePrimaryApplicant"
          label=""
          error={!!errors.netMonthlyTotalIncomePrimaryApplicant}
          errorMessage={errors.netMonthlyTotalIncomePrimaryApplicant?.message}
          renderField={(error) => (
            <Stack direction="column" spacing={1}>
              <Typography variant="body1">Net Monthly (primary applicant)</Typography>
              <CurrencyField
                id="netMonthlyTotalIncomePrimaryApplicantField"
                fullWidth
                sx={{ flexGrow: 1 }}
                control={control}
                name={'netMonthlyTotalIncomePrimaryApplicant'}
                error={error}
                thousandSeparator={''}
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
                <Typography variant="body1">Net Monthly (secondary applicant)</Typography>
                <CurrencyField
                  id="netMonthlyTotalIncomeSecondaryApplicantField"
                  fullWidth
                  sx={{ flexGrow: 1 }}
                  control={control}
                  name={'netMonthlyTotalIncomeSecondaryApplicant'}
                  error={error}
                  thousandSeparator={''}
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
                  <Typography variant="body1">Net Monthly (non-borrowing spouse)</Typography>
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
                />
              </Stack>
            )}
          ></FieldWrapper>
        )}
      </Stack>
    </Stack>
  );
};
