import { CurrencyField, FieldWrapper } from '@/components';
import { ServiceabilityCalculatorSchemaType } from '@/features';
import { InfoOutlined } from '@mui/icons-material';
import { Stack, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ExpensesForm = ({ isMortgage }: { isMortgage: boolean }) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<ServiceabilityCalculatorSchemaType>();

  return (
    <Stack direction="column" mb={2}>
      <Typography gutterBottom variant="h4">
        Expenses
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
          fieldId="accommodationExpense"
          error={!!errors.accommodationExpense}
          errorMessage={errors.accommodationExpense?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                <Typography variant="body1">Monthly Accommodation</Typography>
                <Tooltip placement="top" title="Accommodation expense will include rent, board, mortgage payment, etc">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <CurrencyField
                id="accommodationExpenseField"
                fullWidth
                sx={{ flexGrow: 1 }}
                {...register('accommodationExpense')}
                error={!!errors.accommodationExpense}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </Stack>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="creditCardLimit"
          error={!!errors.creditCardLimit}
          errorMessage={errors.creditCardLimit?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                <Typography variant="body1">Credit Card Limit</Typography>
                <Tooltip placement="top" title="Combined limit of credit cards.">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <CurrencyField
                id="creditCardLimitField"
                fullWidth
                {...register('creditCardLimit')}
                sx={{ flexGrow: 1 }}
                error={!!errors.creditCardLimit}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </Stack>
          )}
        ></FieldWrapper>
      </Stack>

      <Stack
        direction="row"
        justifyContent="space-between"
        alignItems="end"
        spacing={2}
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <FieldWrapper
          fieldId="otherLiabilityExpenses"
          error={!!errors.otherLiabilityExpenses}
          errorMessage={errors.otherLiabilityExpenses?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                <Typography variant="body1">Other Monthly Liabilities</Typography>
                <Tooltip
                  title="Combined monthly repayments of all other expenses for all other liabilities that are not: living expenses,
              accommodation related, or credit card related."
                >
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <CurrencyField
                id="otherLiabilityExpensesField"
                fullWidth
                sx={{ flexGrow: 1 }}
                error={!!errors.otherLiabilityExpenses}
                {...register('otherLiabilityExpenses')}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </Stack>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="generalLivingDeclared"
          error={!!errors.generalLivingDeclared}
          errorMessage={errors.generalLivingDeclared?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                <Typography variant="body1">Monthly General Living</Typography>
                <Tooltip
                  placement="top"
                  title="The declared general living expenses for full household, including spouse and dependants."
                >
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <CurrencyField
                id="generalLivingDeclaredField"
                fullWidth
                sx={{ flexGrow: 1 }}
                error={!!errors.generalLivingDeclared}
                {...register('generalLivingDeclared')}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </Stack>
          )}
        ></FieldWrapper>
      </Stack>

      {isMortgage && (
        <FieldWrapper
          fieldId="ownerOccupiedMortgageBalance"
          error={!!errors.ownerOccupiedMortgageBalance}
          errorMessage={errors.ownerOccupiedMortgageBalance?.message}
          renderField={() => (
            <Stack direction="column" spacing={1}>
              <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center">
                <Typography variant="body1">Mortgage Balance</Typography>
                <Tooltip placement="top" title="The outstanding balance of the owner occupied mortgage, if applicable.">
                  <InfoOutlined color="info" fontSize="small" />
                </Tooltip>
              </Stack>
              <CurrencyField
                id="ownerOccupiedMortgageBalance"
                fullWidth
                sx={{ flexGrow: 1 }}
                {...register('ownerOccupiedMortgageBalance')}
                error={!!errors.ownerOccupiedMortgageBalance}
                currencyOptions={{
                  min: 0,
                  precision: 0,
                  thousandSeparator: '',
                }}
              />
            </Stack>
          )}
        ></FieldWrapper>
      )}
    </Stack>
  );
};
