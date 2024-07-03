import {
  CurrencyField,
  DatePickerField,
  FieldWrapper,
  LayoutGrid,
  PercentageField,
  StyledTableRow,
  ToggleButtonField,
} from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumValuesFrequency } from '@/types/enums';
import {
  Autocomplete,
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
import { PropertyInvestmentFormSchemaType } from './PropertyInvestmentForm.component';

export type PropertyInvestmentIncomeDetailsFormProps = {
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  applicantOneName?: string;
  applicantTwoName?: string;
  showSplitIncomeSection: boolean;
};

export const PropertyInvestmentIncomeDetailsForm = ({
  showSplitIncomeSection,
  applicantOneName,
  applicantTwoName,
}: PropertyInvestmentIncomeDetailsFormProps) => {
  const {
    formState: { errors },
    control,
    watch,
    setValue,
  } = useFormContext<PropertyInvestmentFormSchemaType>();

  const [splitRentalIncome, incomeAmount, primaryApplicantSplit] = watch([
    'incomeDetails.splitRentalIncome',
    'incomeDetails.incomeAmount',
    'incomeDetails.primaryApplicant.amount',
  ]);

  const incomeSplitError = useMemo(
    () => Number(primaryApplicantSplit) > Number(incomeAmount),
    [incomeAmount, primaryApplicantSplit]
  );

  const handleIncomeAmountChange = useCallback(
    (value: string) => {
      setValue('incomeDetails.primaryApplicant.amount', value);
      setValue('incomeDetails.primaryApplicant.percentage', '100');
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
      setValue('incomeDetails.primaryApplicant.percentage', isFinite(percentage) ? String(percentage) : '');
    },
    [incomeAmount, setValue]
  );

  const handlePrimaryApplicantPercentageChange = useCallback(
    (value: string) => {
      const amount = (Number(value) / 100) * Number(incomeAmount);
      setValue('incomeDetails.primaryApplicant.amount', isFinite(amount) ? String(amount) : '0');
    },
    [incomeAmount, setValue]
  );

  return (
    <Stack spacing={1}>
      <Typography variant={'h3'}>Income Details</Typography>

      <Typography color={'text.secondary'} variant={'h6'}>
        Rental Income
      </Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          fieldId={'startDate'}
          label={'Start Date'}
          error={!!errors.incomeDetails?.startDate}
          errorMessage={errors.incomeDetails?.startDate?.message}
          renderField={(error) => (
            <DatePickerField
              id="startDate"
              control={control}
              name="incomeDetails.startDate"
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
          error={!!errors.incomeDetails?.incomeAmount}
          errorMessage={errors.incomeDetails?.incomeAmount?.message}
          renderField={() => (
            <CurrencyField
              id={'incomeAmount'}
              control={control}
              name={'incomeDetails.incomeAmount'}
              onChange={handleIncomeAmountChange}
            />
          )}
        />

        <FieldWrapper
          fieldId={'incomePeriod'}
          label={'Income Period'}
          error={!!errors.incomeDetails?.incomePeriod}
          errorMessage={errors.incomeDetails?.incomePeriod?.message}
          renderField={(error, id) => (
            <Controller
              shouldUnregister
              control={control}
              name={'incomeDetails.incomePeriod'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(NodifiEnumValuesFrequency)}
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
                  name={'incomeDetails.splitRentalIncome'}
                  control={control}
                  exclusive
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
                          name={'incomeDetails.primaryApplicant.amount'}
                          maxValue={Number(incomeAmount)}
                          onChange={handlePrimaryApplicantAmountChange}
                        />
                      </TableCell>
                      <TableCell>
                        <PercentageField
                          fullWidth
                          control={control}
                          name={'incomeDetails.primaryApplicant.percentage'}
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
    </Stack>
  );
};
