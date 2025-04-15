import {
  Autocomplete,
  Button,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TextField,
  ToggleButton,
  Typography,
} from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, incomeFrequencyOptions } from '../../../constants';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

export type PropertyInvestmentIncomeDetailsFormProps = {
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  applicantOneName?: string;
  applicantTwoName?: string;
  showSplitIncomeSection: boolean;
  onRemoveIncomeDetails: () => void;
};

export const PropertyInvestmentIncomeDetailsForm = ({
  showSplitIncomeSection,
  applicantOneName,
  applicantTwoName,
  onRemoveIncomeDetails,
}: PropertyInvestmentIncomeDetailsFormProps) => {
  const {
    formState: { errors },
    control,
    watch,
    setValue,
    getValues,
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

  const [splitRentalIncome, incomeAmount, primaryApplicantSplit] = watch([
    'income.split.splitRentalIncome',
    'income.amount',
    'income.split.primary.amount',
  ]);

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

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography color={'text.secondary'} variant={'h6'}>
          Rental Income
        </Typography>
        <Button variant={'text'} color={'error'} onClick={onRemoveIncomeDetails}>
          Remove
        </Button>
      </Stack>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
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

      <Typography variant={'h4'}>Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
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
      </LayoutGrid>

      {showSplitIncomeSection && (
        <Stack spacing={1}>
          <Typography variant="h3">Split Income</Typography>

          <Typography>Quickly split rental income shared across multiple individuals on this application.</Typography>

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
                        <Typography>{applicantOneName}</Typography>
                      </TableCell>
                      <TableCell>
                        <CurrencyField
                          fullWidth
                          control={control}
                          placeholder="0"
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
                        <Typography>{applicantTwoName}</Typography>
                      </TableCell>
                      <TableCell align={'right'}>${secondaryApplicantAmount}</TableCell>
                      <TableCell align={'right'}>{secondaryApplicantPercentage}%</TableCell>
                    </StyledTableRow>
                  </TableBody>
                  <TableFooter>
                    <StyledTableRow noCursor>
                      <TableCell>Total</TableCell>
                      <TableCell align={'right'}>
                        <Typography variant={'body2'}>${incomeAmount || '0'}</Typography>
                      </TableCell>
                      <TableCell align={'right'}>
                        <Typography variant={'body2'}>100%</Typography>
                      </TableCell>
                    </StyledTableRow>
                  </TableFooter>
                </Table>
              </TableContainer>

              {incomeSplitError && (
                <Typography variant="small" color="error">
                  Warning. Income split can not exceed the income amount.
                </Typography>
              )}
            </Stack>
          )}
        </Stack>
      )}
    </>
  );
};
