import {
  Autocomplete,
  InputAdornment,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TextField,
  ToggleButton,
  Typography,
  useMediaQuery,
} from '@mui/material';
import currency from 'currency.js';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { DateFormat, incomeFrequencyOptions } from '../../../constants';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

export type CustomerInvestmentPropertyIncomeFormProps = {
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const CustomerInvestmentPropertyIncomeForm = ({ applicants }: CustomerInvestmentPropertyIncomeFormProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  const {
    formState: { errors },
    control,
    setValue,
    getValues,
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

  const [splitRentalIncome, incomeAmount, primaryApplicantSplit, assignedTo] = useWatch({
    control,
    name: ['income.split.splitRentalIncome', 'income.amount', 'income.split.primary.amount', 'assignedTo'],
  });

  const showSplitIncomeSection = useMemo(() => assignedTo && assignedTo?.length > 1, [assignedTo]);

  const incomeSplitError = useMemo(
    () => Number(primaryApplicantSplit) > Number(incomeAmount),
    [incomeAmount, primaryApplicantSplit]
  );

  const handleIncomeAmountChange = useCallback(
    (value: string) => {
      setValue('income.split.primary.amount', value);
      setValue('income.split.primary.percentage', '100');
    },
    [setValue]
  );

  const secondaryApplicantAmount = useMemo(() => {
    const amount = Number(incomeAmount) - Number(primaryApplicantSplit);
    return isNaN(amount) ? '0' : amount.toFixed();
  }, [incomeAmount, primaryApplicantSplit]);

  const secondaryApplicantPercentage = useMemo(() => {
    const percentage = (Number(secondaryApplicantAmount) / Number(incomeAmount)) * 100;
    return isNaN(percentage) ? '0' : percentage.toFixed(2);
  }, [incomeAmount, secondaryApplicantAmount]);

  const handlePrimaryApplicantAmountChange = useCallback(
    (value: string) => {
      const percentage = (Number(value) / Number(incomeAmount)) * 100;
      setValue('income.split.primary.percentage', isFinite(percentage) ? String(percentage) : '');
    },
    [incomeAmount, setValue]
  );

  const handlePrimaryApplicantPercentageChange = useCallback(
    (value: string) => {
      const amount = (Number(value) / 100) * Number(incomeAmount);
      setValue('income.split.primary.amount', isFinite(amount) ? String(amount) : '0');
    },
    [incomeAmount, setValue]
  );

  const handleSplitRentalIncomeChange = useCallback(() => {
    if (getValues('income.split.splitRentalIncome') === false) {
      setValue('income.split.primary.percentage', '100');
      handlePrimaryApplicantPercentageChange('100');
    }
  }, [getValues, setValue, handlePrimaryApplicantPercentageChange]);

  const applicantOneName = useMemo(() => {
    return applicants?.[0]?.entity.name ?? 'Applicant 1';
  }, [applicants]);

  const applicantTwoName = useMemo(() => {
    return applicants?.[1]?.entity.name ?? 'Applicant 2';
  }, [applicants]);

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          fieldId={'incomeAmount'}
          label={'Income Amount'}
          error={!!errors.income?.amount}
          errorMessage={errors.income?.amount?.message}
          renderField={() => (
            <CurrencyField
              id={'incomeAmount'}
              control={control}
              name={'income.amount'}
              onChange={handleIncomeAmountChange}
            />
          )}
        />

        <FieldWrapper
          fieldId={'incomePeriod'}
          label={'Income Period'}
          error={!!errors.income?.frequency}
          errorMessage={errors.income?.frequency?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'income.frequency'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={incomeFrequencyOptions.map((o) => o.value)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'startDate'}
          label={'Start Date'}
          error={!!errors.income?.start}
          errorMessage={errors.income?.start?.message}
          renderField={(error) => (
            <DatePickerField
              id="startDate"
              control={control}
              name="income.start"
              disableFuture
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />
      </LayoutGrid>

      {showSplitIncomeSection && (
        <Stack spacing={1}>
          <Typography variant="h3">Split Income</Typography>

          <Typography color={'textSecondary'}>
            Would you like to split the rental income across both people on the application?
          </Typography>

          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 3 }}>
            <FieldWrapper
              fieldId={'splitRentalIncome'}
              label={'Split Rental Income?'}
              renderField={() => (
                <ToggleButtonField
                  id={'splitRentalIncome'}
                  name={'income.split.splitRentalIncome'}
                  control={control}
                  exclusive
                  onChange={handleSplitRentalIncomeChange}
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </LayoutGrid>

          {splitRentalIncome && (
            <Stack spacing={1}>
              {isMobile ? (
                <Stack spacing={1.5}>
                  <FieldWrapper
                    label={applicantOneName}
                    fieldId={'applicantOneIncomeDollar'}
                    renderField={() => (
                      <LayoutGrid breakPoints={{ xs: 6 }} spacing={3}>
                        <CurrencyField
                          fullWidth
                          control={control}
                          placeholder={'0'}
                          name={'income.split.primary.amount'}
                          maxValue={Number(incomeAmount)}
                          onChange={handlePrimaryApplicantAmountChange}
                        />

                        <PercentageField
                          fullWidth
                          control={control}
                          name={'income.split.primary.percentage'}
                          onChange={handlePrimaryApplicantPercentageChange}
                        />
                      </LayoutGrid>
                    )}
                  />

                  <FieldWrapper
                    label={applicantTwoName}
                    fieldId={'applicantTwoIncomeDollar'}
                    renderField={() => (
                      <LayoutGrid breakPoints={{ xs: 6 }} spacing={3}>
                        <NumericFormat
                          fullWidth
                          customInput={TextField}
                          disabled
                          slotProps={{
                            htmlInput: {
                              style: { textAlign: 'right' },
                            },
                            input: {
                              startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                            },
                          }}
                          thousandSeparator={','}
                          value={secondaryApplicantAmount}
                        />
                        <NumericFormat
                          allowNegative={false}
                          customInput={TextField}
                          disabled
                          slotProps={{
                            input: {
                              endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                              inputProps: { style: { textAlign: 'right' } },
                            },
                          }}
                          value={secondaryApplicantPercentage}
                        />
                      </LayoutGrid>
                    )}
                  />
                </Stack>
              ) : (
                <TableContainer>
                  <Table>
                    <TableHead>
                      <StyledTableRow noCursor>
                        <TableCell>Individual</TableCell>
                        <TableCell width={250}>Dollar</TableCell>
                        <TableCell width={250}>Percentage</TableCell>
                      </StyledTableRow>
                    </TableHead>
                    <TableBody>
                      <StyledTableRow noCursor noHover>
                        <TableCell>
                          <Typography variant={'body2'}>{applicantOneName}</Typography>
                        </TableCell>
                        <TableCell>
                          <CurrencyField
                            fullWidth
                            control={control}
                            placeholder={'0'}
                            name={'income.split.primary.amount'}
                            maxValue={Number(incomeAmount)}
                            onChange={handlePrimaryApplicantAmountChange}
                          />
                        </TableCell>
                        <TableCell>
                          <PercentageField
                            fullWidth
                            control={control}
                            name={'income.split.primary.percentage'}
                            onChange={handlePrimaryApplicantPercentageChange}
                          />
                        </TableCell>
                      </StyledTableRow>
                      <StyledTableRow noCursor noHover>
                        <TableCell>
                          <Typography variant={'body2'}>{applicantTwoName}</Typography>
                        </TableCell>
                        <TableCell>
                          <NumericFormat
                            fullWidth
                            customInput={TextField}
                            disabled
                            slotProps={{
                              htmlInput: {
                                style: { textAlign: 'right' },
                              },
                              input: {
                                startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                              },
                            }}
                            thousandSeparator={','}
                            value={secondaryApplicantAmount}
                          />
                        </TableCell>
                        <TableCell align={'right'}>
                          <NumericFormat
                            allowNegative={false}
                            customInput={TextField}
                            disabled
                            slotProps={{
                              input: {
                                endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                                inputProps: { style: { textAlign: 'right' } },
                              },
                            }}
                            value={secondaryApplicantPercentage}
                          />
                        </TableCell>
                      </StyledTableRow>
                      <StyledTableRow noCursor noBorderBottom>
                        <TableCell>
                          <Typography variant={'body2'}>Total</Typography>
                        </TableCell>
                        <TableCell align={'right'}>
                          <Typography variant={'body2'}>{currency(incomeAmount || '0').format()}</Typography>
                        </TableCell>
                        <TableCell align={'right'}>
                          <Typography variant={'body2'}>100%</Typography>
                        </TableCell>
                      </StyledTableRow>
                    </TableBody>
                  </Table>
                </TableContainer>
              )}

              {incomeSplitError && (
                <Typography variant={'small'} color={'error'}>
                  Warning. Income split can not exceed the income amount.
                </Typography>
              )}
            </Stack>
          )}
        </Stack>
      )}
    </Stack>
  );
};
