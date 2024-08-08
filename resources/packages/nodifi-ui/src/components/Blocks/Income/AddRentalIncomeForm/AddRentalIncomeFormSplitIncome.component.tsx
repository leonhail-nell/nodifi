import {
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  PercentageField,
  StyledTableRow,
  ToggleButtonField,
} from '@/components';
import { IncomeSplitFormSchemaType, IndividualIncomeDetailsFormSchemaType } from '@/schemas';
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

export type AddRentalIncomeFormSplitIncomeProps = {
  applicantOneName?: string;
  applicantTwoName?: string;
  showSplitIncomeSection: boolean;
};

export const AddRentalIncomeFormSplitIncome = ({
  showSplitIncomeSection,
  applicantOneName,
  applicantTwoName,
}: AddRentalIncomeFormSplitIncomeProps) => {
  const {
    formState: { errors },
    control,
    watch,
    setValue,
    getValues,
  } = useFormContext<IndividualIncomeDetailsFormSchemaType & IncomeSplitFormSchemaType>();

  const [splitRentalIncome, incomeAmount, primaryApplicantAmount] = watch([
    'incomeSplit.splitRentalIncome',
    'individualIncomeDetails.incomeAmount',
    'incomeSplit.primaryPerson.amount',
  ]);

  const incomeSplitError = useMemo(
    () => Number(primaryApplicantAmount) > Number(incomeAmount),
    [incomeAmount, primaryApplicantAmount]
  );

  const handleIncomeAmountChange = useCallback(
    (value: string) => {
      setValue('incomeSplit.primaryPerson.amount', value);
      setValue('incomeSplit.primaryPerson.percentage', '100');
    },
    [setValue]
  );

  const secondaryApplicantAmount = useMemo(() => {
    const amount = Number(incomeAmount) - Number(primaryApplicantAmount);
    return isNaN(amount) ? '0' : amount.toFixed();
  }, [incomeAmount, primaryApplicantAmount]);

  const secondaryApplicantPercentage = useMemo(() => {
    const percentage = (Number(secondaryApplicantAmount) / Number(incomeAmount)) * 100;
    return isNaN(percentage) ? '0' : percentage.toFixed(2);
  }, [incomeAmount, secondaryApplicantAmount]);

  const handlePrimaryApplicantAmountChange = useCallback(
    (value: string) => {
      const percentage = (Number(value) / Number(incomeAmount)) * 100;
      setValue('incomeSplit.primaryPerson.percentage', isFinite(percentage) ? String(percentage) : '');
    },
    [incomeAmount, setValue]
  );

  const handlePrimaryApplicantPercentageChange = useCallback(
    (value: string) => {
      const amount = (Number(value) / 100) * Number(incomeAmount);
      setValue('incomeSplit.primaryPerson.amount', isFinite(amount) ? String(amount) : '0');
    },
    [incomeAmount, setValue]
  );

  const handleSplitRentalIncomeChange = useCallback(() => {
    if (getValues('incomeSplit.splitRentalIncome') === false) {
      setValue('incomeSplit.primaryPerson.percentage', '100');
      handlePrimaryApplicantPercentageChange('100');
    }
  }, [getValues, setValue, handlePrimaryApplicantPercentageChange]);

  return (
    <Stack spacing={1}>
      <Typography variant={'h4'}>Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          fieldId={'incomeAmount'}
          label={'Income Amount'}
          error={!!errors.individualIncomeDetails?.incomeAmount}
          errorMessage={errors.individualIncomeDetails?.incomeAmount?.message}
          renderField={() => (
            <CurrencyField
              id={'incomeAmount'}
              control={control}
              name={'individualIncomeDetails.incomeAmount'}
              onChange={handleIncomeAmountChange}
            />
          )}
        />

        <FieldWrapper
          fieldId={'incomePeriod'}
          label={'Income Period'}
          error={!!errors.individualIncomeDetails?.incomePeriod}
          errorMessage={errors.individualIncomeDetails?.incomePeriod?.message}
          renderField={(error, id) => (
            <Controller
              shouldUnregister
              control={control}
              name={'individualIncomeDetails.incomePeriod'}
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
                  name={'incomeSplit.splitRentalIncome'}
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
                          name={'incomeSplit.primaryPerson.amount'}
                          maxValue={Number(incomeAmount)}
                          onChange={handlePrimaryApplicantAmountChange}
                        />
                      </TableCell>
                      <TableCell>
                        <PercentageField
                          fullWidth
                          control={control}
                          name={'incomeSplit.primaryPerson.percentage'}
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
