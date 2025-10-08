import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataInsurancesSectionProps = {
  data: BankStatementDataLivingExpensesSchemaType['insurances'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataInsurancesSection = ({
  data,
  bankStatementLivingExpenses,
}: BankStatementDataInsurancesSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const insurancesValues = watch([
    'insurances.homeAndContentsInsurance',
    'insurances.motorVehicleInsurance',
    'insurances.otherVehicleInsurance',
    'insurances.healthInsurance',
    'insurances.sicknessAccidentIncomeLifeInsurance',
    'insurances.otherInsurance',
  ]);
  const insurancesTotal = useMemo(() => totalExpenses(insurancesValues), [insurancesValues]);

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Insurances</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(insurancesTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Home & Contents Insurance'}
        control={control}
        name={'insurances.homeAndContentsInsurance'}
        toggleName={'insurances.homeAndContentsInsuranceToggle'}
        currentValue={data.homeAndContentsInsurance}
      />
      <BankStatementDataTableRow
        title={'Motor Vehicle Insurance'}
        control={control}
        name={'insurances.motorVehicleInsurance'}
        toggleName={'insurances.motorVehicleInsuranceToggle'}
        currentValue={data.motorVehicleInsurance}
      />
      <BankStatementDataTableRow
        title={'Other Vehicle Insurance'}
        control={control}
        name={'insurances.otherVehicleInsurance'}
        toggleName={'insurances.otherVehicleInsuranceToggle'}
        currentValue={data.otherVehicleInsurance}
      />
      <BankStatementDataTableRow
        title={'Health Insurance'}
        control={control}
        name={'insurances.healthInsurance'}
        toggleName={'insurances.healthInsuranceToggle'}
        currentValue={data.healthInsurance}
      />
      <BankStatementDataTableRow
        title={'Sickness, Accident, Income, Life Insurance'}
        control={control}
        name={'insurances.sicknessAccidentIncomeLifeInsurance'}
        toggleName={'insurances.sicknessAccidentIncomeLifeInsuranceToggle'}
        currentValue={data.sicknessAccidentIncomeLifeInsurance}
      />
      <BankStatementDataTableRow
        title={'Other Insurance'}
        control={control}
        name={'insurances.otherInsurance'}
        toggleName={'insurances.otherInsuranceToggle'}
        currentValue={data.otherInsurance}
        bankStatementValue={bankStatementLivingExpenses?.otherInsurance.value}
      />
    </>
  );
};
