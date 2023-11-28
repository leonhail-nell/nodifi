import { CurrencyField, FieldWrapper } from '@/components';
import { ServiceabilityCalculatorFormWrapperSchemaType } from '@/features/serviceabilityCalculator/ServiceabilityCalculator/ServiceabilityCalculator.schema';
import Info from '@mui/icons-material/Info';
import { Box, Tooltip, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ExpensesForm = ({ isMortgage }: { isMortgage: boolean }) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<ServiceabilityCalculatorFormWrapperSchemaType>();

  return (
    <>
      <Box marginBottom={2}>
        <Typography gutterBottom variant="h4" component="h4">
          Expenses
        </Typography>
      </Box>

      <Box display={'flex'} gap={2} sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}>
        <FieldWrapper
          fieldId="accommodationExpense"
          error={!!errors.accommodationExpense}
          errorMessage={errors.accommodationExpense?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Monthly Accommodation
                </Typography>
                <Tooltip placement="top" title="Accommodation expense will include rent, board, mortgage payment, etc">
                  <Info color="info" />
                </Tooltip>
              </Box>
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
            </>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="creditCardLimit"
          error={!!errors.creditCardLimit}
          errorMessage={errors.creditCardLimit?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Credit Card Limit
                </Typography>
                <Tooltip placement="top" title="Combined limit of credit cards.">
                  <Info color="info" />
                </Tooltip>
              </Box>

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
            </>
          )}
        ></FieldWrapper>
      </Box>

      <Box display={'flex'} gap={2} sx={{ flexWrap: { xs: 'wrap', md: 'nowrap' } }}>
        <FieldWrapper
          fieldId="otherLiabilityExpenses"
          error={!!errors.otherLiabilityExpenses}
          errorMessage={errors.otherLiabilityExpenses?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Other Monthly Liabilities
                </Typography>
                <Tooltip
                  title="Combined monthly repayments of all other expenses for all other liabilities that are not: living expenses,
              accommodation related, or credit card related."
                >
                  <Info color="info" />
                </Tooltip>
              </Box>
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
            </>
          )}
        ></FieldWrapper>

        <FieldWrapper
          fieldId="generalLivingDeclared"
          error={!!errors.generalLivingDeclared}
          errorMessage={errors.generalLivingDeclared?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Monthly General Living
                </Typography>
                <Tooltip
                  placement="top"
                  title="The declared general living expenses for full household, including spouse and dependants."
                >
                  <Info color="info" />
                </Tooltip>
              </Box>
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
            </>
          )}
        ></FieldWrapper>
      </Box>
      {isMortgage && (
        <FieldWrapper
          fieldId="ownerOccupiedMortgageBalance"
          error={!!errors.ownerOccupiedMortgageBalance}
          errorMessage={errors.ownerOccupiedMortgageBalance?.message}
          renderField={() => (
            <>
              <Box alignItems={'center'} display={'flex'} gap={1} flexWrap={'nowrap'} marginBottom={1}>
                <Typography variant="body1" component="span">
                  Mortgage Balance
                </Typography>
                <Tooltip placement="top" title="The outstanding balance of the owner occupied mortgage, if applicable.">
                  <Info color="info" />
                </Tooltip>
              </Box>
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
            </>
          )}
        ></FieldWrapper>
      )}
    </>
  );
};
