import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const VehicleRunningCostExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'vehicleRunningCosts.motorVehicleRegistration',
    'vehicleRunningCosts.motorVehicleMaintenance',
    'vehicleRunningCosts.motorVehicleFuel',
    'vehicleRunningCosts.otherVehicleRegistration',
    'vehicleRunningCosts.otherVehicleMaintenance',
    'vehicleRunningCosts.otherVehicleFuel',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Vehicle Running Costs'} value={total} />}

      <ExpenseItem
        title={'Motor Vehicle Registration'}
        name={'vehicleRunningCosts.motorVehicleRegistration'}
        value={getValues('vehicleRunningCosts.motorVehicleRegistration')}
        {...rest}
      />

      <ExpenseItem
        title={'Motor Vehicle Maintenance'}
        name={'vehicleRunningCosts.motorVehicleMaintenance'}
        value={getValues('vehicleRunningCosts.motorVehicleMaintenance')}
        {...rest}
      />

      <ExpenseItem
        title={'Motor Vehicle Fuel'}
        name={'vehicleRunningCosts.motorVehicleFuel'}
        value={getValues('vehicleRunningCosts.motorVehicleFuel')}
        {...rest}
      />

      <ExpenseItem
        title={'Other Vehicle Registration'}
        name={'vehicleRunningCosts.otherVehicleRegistration'}
        value={getValues('vehicleRunningCosts.otherVehicleRegistration')}
        {...rest}
      />

      <ExpenseItem
        title={'Other Vehicle Maintenance'}
        name={'vehicleRunningCosts.otherVehicleMaintenance'}
        value={getValues('vehicleRunningCosts.otherVehicleMaintenance')}
        {...rest}
      />

      <ExpenseItem
        title={'Other Vehicle Fuel'}
        name={'vehicleRunningCosts.otherVehicleFuel'}
        value={getValues('vehicleRunningCosts.otherVehicleFuel')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
