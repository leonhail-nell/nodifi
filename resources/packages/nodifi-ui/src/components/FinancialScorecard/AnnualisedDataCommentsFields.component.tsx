import { InputAdornment, Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { FinancialScorecardFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const AnnualisedDataCommentsFields = ({ currentPeriodIndex }: { currentPeriodIndex: number }) => {
  const {
    formState: { errors },
    register,
  } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  return (
    <>
      <Stack spacing={2}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, lg: 6 }}>
          <Stack>
            <Typography variant="body2">Price increase/decrease</Typography>
            <Typography variant="small">
              Document the forecasted movement in the unit price for the main product/service over the next financial
              year. Capture the reason and context for the expected change.
            </Typography>
          </Stack>
          <FieldWrapper
            fieldId={`periods.${currentPeriodIndex}.comments.price`}
            error={!!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.price}
            errorMessage={
              errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.price?.message
            }
            renderField={(error) => (
              <TextField
                error={error}
                id={'comments.price'}
                {...register(`input.periods.${currentPeriodIndex}.annualisationCommentary.variations.price`)}
                placeholder="Comments"
                multiline
                rows={2}
              />
            )}
          />
          <Stack>
            <Typography variant="body2">COGS increase/decrease</Typography>
            <Typography variant="small">
              Document the forecasted movement in COGS for the next financial year. Capture the reason and context for
              any expected change.
            </Typography>
          </Stack>
          <FieldWrapper
            fieldId={`periods.${currentPeriodIndex}.comments.cogs`}
            error={!!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.cogs}
            errorMessage={
              errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.cogs?.message
            }
            renderField={(error) => (
              <TextField
                error={error}
                id={'comments.cogs'}
                {...register(`input.periods.${currentPeriodIndex}.annualisationCommentary.variations.cogs`)}
                placeholder="Comments"
                multiline
                rows={2}
              />
            )}
          />
          <Stack>
            <Typography variant="body2">Overheads increase/decrease</Typography>
            <Typography variant="small">
              Document the forecasted movement in the total expenses over the next financial year. Capture the reason
              and context for the expected change (including single expenses such as wages, utilities etc.)
            </Typography>
          </Stack>
          <FieldWrapper
            fieldId="comments.overheads"
            error={!!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.overheads}
            errorMessage={
              errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.overheads?.message
            }
            renderField={(error) => (
              <TextField
                error={error}
                id={'comments.overheads'}
                {...register(`input.periods.${currentPeriodIndex}.annualisationCommentary.variations.overheads`)}
                placeholder="Comments"
                multiline
                rows={2}
              />
            )}
          />
          <Stack>
            <Typography variant="body2">Sales increase/decrease</Typography>
            <Typography variant="small">
              Document forecasted turnover for the coming financial year. Capture the reasons and context for the
              expected movement, including any assumptions.
            </Typography>
          </Stack>
          <FieldWrapper
            fieldId="comments.sales"
            error={!!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.sales}
            errorMessage={
              errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.variations?.sales?.message
            }
            renderField={(error) => (
              <TextField
                error={error}
                id={'comments.sales'}
                {...register(`input.periods.${currentPeriodIndex}.annualisationCommentary.variations.sales`)}
                placeholder="Comments"
                multiline
                rows={2}
              />
            )}
          />
        </LayoutGrid>
      </Stack>

      <Typography variant="h3">Balance Sheet Ratio Review</Typography>
      <Stack spacing={2}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, lg: 6 }}>
          <Stack>
            <Typography variant="body2">Terms of trade Creditors</Typography>
            <Typography variant="small">
              Average term (days) negotiated with business suppliers. Include insights such as largest client, range or
              terms negotiated and whether any changes are expected changes in the next 12 months.
            </Typography>
          </Stack>
          <Stack spacing={1}>
            <FieldWrapper
              fieldId="comments.termsOfTradeCreditorsDays"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet
                  ?.creditorTermsOfTrade?.days
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.creditorTermsOfTrade
                  ?.days?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.termsOfTradeCreditorsDays'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.creditorTermsOfTrade.days`
                  )}
                  placeholder="0"
                  inputProps={{
                    sx: { textAlign: 'right', '&::placeholder': { textAlign: 'right' } },
                  }}
                  InputProps={{ endAdornment: <InputAdornment position="end">Days</InputAdornment> }}
                />
              )}
            />
            <FieldWrapper
              fieldId="comments.termsOfTradeCreditors"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet
                  ?.creditorTermsOfTrade?.comments
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.creditorTermsOfTrade
                  ?.comments?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.termsOfTradeCreditors'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.creditorTermsOfTrade.comments`
                  )}
                  placeholder="Comments"
                  multiline
                  rows={2}
                />
              )}
            />
          </Stack>
          <Stack>
            <Typography variant="body2">Terms of Trade Debitors</Typography>
            <Typography variant="small">
              Average term (days) provided to the customers. Capture key insights including largest debtors, and whether
              there are any expected changes in the next 12 months.
            </Typography>
          </Stack>
          <Stack spacing={1}>
            <FieldWrapper
              fieldId="comments.termsOfTradeDebitorsDays"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet
                  ?.debitorTermsOfTrade?.days
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.debitorTermsOfTrade
                  ?.days?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.termsOfTradeDebitorsDays'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.debitorTermsOfTrade.days`
                  )}
                  placeholder="0"
                  inputProps={{ sx: { textAlign: 'right', '&::placeholder': { textAlign: 'right' } } }}
                  InputProps={{ endAdornment: <InputAdornment position="end">Days</InputAdornment> }}
                />
              )}
            />
            <FieldWrapper
              fieldId="comments.termsOfTradeDebitors"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet
                  ?.debitorTermsOfTrade?.comments
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.debitorTermsOfTrade
                  ?.comments?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.termsOfTradeDebitors'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.debitorTermsOfTrade.comments`
                  )}
                  placeholder="Comments"
                  multiline
                  rows={2}
                />
              )}
            />
          </Stack>
          <Stack>
            <Typography variant="body2">Inventory Turnover</Typography>
            <Typography variant="small">
              How long it takes for the business to turnover its entire stock? Will this continue at the current level,
              or are changes expected in the next 12 months.
            </Typography>
          </Stack>
          <Stack spacing={1}>
            <FieldWrapper
              fieldId="comments.inventoryTurnoverDays"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.inventoryTurnover
                  ?.days
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.inventoryTurnover
                  ?.days?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.inventoryTurnoverDays'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.inventoryTurnover.days`
                  )}
                  placeholder="0"
                  inputProps={{ sx: { textAlign: 'right', '&::placeholder': { textAlign: 'right' } } }}
                  InputProps={{ endAdornment: <InputAdornment position="end">Days</InputAdornment> }}
                />
              )}
            />
            <FieldWrapper
              fieldId="comments.inventoryTurnover"
              error={
                !!errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.inventoryTurnover
                  ?.comments
              }
              errorMessage={
                errors.input?.periods?.[currentPeriodIndex]?.annualisationCommentary?.balanceSheet?.inventoryTurnover
                  ?.comments?.message
              }
              renderField={(error) => (
                <TextField
                  error={error}
                  id={'comments.inventoryTurnover'}
                  {...register(
                    `input.periods.${currentPeriodIndex}.annualisationCommentary.balanceSheet.inventoryTurnover.comments`
                  )}
                  placeholder="Comments"
                  multiline
                  rows={2}
                />
              )}
            />
          </Stack>
        </LayoutGrid>
      </Stack>
    </>
  );
};
