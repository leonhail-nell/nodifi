import {
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  ToggleButton,
  Typography,
} from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useCallback, useEffect, useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { IncomeSplitFormSchemaType, IndividualIncomeDetailsFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

type AddRentalIncomeFormSplitIncomeProps = {
  applicantOneName?: string;
  applicantTwoName?: string;
  showSplitIncomeSection: boolean;
  primaryApplicant: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
};

export const AddRentalIncomeFormSplitIncome = ({
  showSplitIncomeSection,
  applicantOneName,
  applicantTwoName,
  primaryApplicant,
}: AddRentalIncomeFormSplitIncomeProps) => {
  const {
    control,
    watch,
    setValue,
    formState: { dirtyFields },
  } = useFormContext<IndividualIncomeDetailsFormSchemaType & IncomeSplitFormSchemaType>();

  const [splitRentalIncome, incomeAmount, primaryApplicantAmount, primaryApplicantPercentage] = watch([
    'incomeSplit.splitRentalIncome',
    'individualIncomeDetails.incomeAmount',
    'incomeSplit.primaryPerson.amount',
    'incomeSplit.primaryPerson.percentage',
  ]);

  const { person: applicantId } = useParams();

  const incomeSplitError = useMemo(
    () => Number(primaryApplicantAmount) > Number(incomeAmount),
    [incomeAmount, primaryApplicantAmount]
  );

  const secondaryApplicantAmount = useMemo(() => {
    const amount = Number(incomeAmount) - Number(primaryApplicantAmount);
    return isNaN(amount) ? '0' : amount.toFixed(2);
  }, [incomeAmount, primaryApplicantAmount]);

  const secondaryApplicantPercentage = useMemo(() => {
    const percentage = (Number(secondaryApplicantAmount) / Number(incomeAmount)) * 100;
    return isNaN(percentage) ? '0' : percentage.toFixed(2);
  }, [incomeAmount, secondaryApplicantAmount]);

  const isPrimaryApplicant = useMemo(
    () => applicantId === primaryApplicant.entity.id,
    [applicantId, primaryApplicant.entity.id]
  );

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
    setValue('incomeSplit.primaryPerson.percentage', isPrimaryApplicant ? '100' : '0');
    handlePrimaryApplicantPercentageChange(isPrimaryApplicant ? '100' : '0');
  }, [setValue, handlePrimaryApplicantPercentageChange, isPrimaryApplicant]);

  useEffect(() => {
    if (dirtyFields.individualIncomeDetails?.incomeAmount) {
      handlePrimaryApplicantPercentageChange(primaryApplicantPercentage);
    }
  }, [
    dirtyFields.individualIncomeDetails?.incomeAmount,
    primaryApplicantPercentage,
    handlePrimaryApplicantPercentageChange,
  ]);

  return (
    <Stack spacing={1}>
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
                          decimalScale={2}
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
                      <TableCell align={'right'}>{formatCurrency(secondaryApplicantAmount)}</TableCell>
                      <TableCell align={'right'}>{secondaryApplicantPercentage}%</TableCell>
                    </StyledTableRow>
                  </TableBody>
                  <TableFooter>
                    <StyledTableRow noCursor>
                      <TableCell>Total</TableCell>
                      <TableCell align={'right'}>
                        <Typography variant={'body2'}>{formatCurrency(incomeAmount)}</Typography>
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
