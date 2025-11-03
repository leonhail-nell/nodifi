import { Divider, Stack } from '@mui/material';
import { totalExpenses } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const VehicleRunningCostExpenses = ({
  headerTotal,
  footerTotal,
  displayableExpenses,
  ...rest
}: ExpensesProps) => {
  const { getValues, control, watch } = useFormContext<ExpensesSchemaType>();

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

      {displayableExpenses?.vehicleExpenses && (
        <Stack divider={<Divider />}>
          <ExpenseItem
            control={control}
            title={'Motor Vehicle Registration'}
            name={'vehicleRunningCosts.motorVehicleRegistration'}
            value={getValues('vehicleRunningCosts.motorVehicleRegistration')}
            {...rest}
          />
          <ExpenseItem
            control={control}
            title={'Motor Vehicle Maintenance'}
            name={'vehicleRunningCosts.motorVehicleMaintenance'}
            value={getValues('vehicleRunningCosts.motorVehicleMaintenance')}
            {...rest}
          />
          <ExpenseItem
            control={control}
            title={'Motor Vehicle Fuel'}
            name={'vehicleRunningCosts.motorVehicleFuel'}
            value={getValues('vehicleRunningCosts.motorVehicleFuel')}
            {...rest}
          />
        </Stack>
      )}

      {displayableExpenses?.otherVehicleExpenses && (
        <Stack divider={<Divider />}>
          <ExpenseItem
            control={control}
            title={'Other Vehicle Registration'}
            name={'vehicleRunningCosts.otherVehicleRegistration'}
            value={getValues('vehicleRunningCosts.otherVehicleRegistration')}
            {...rest}
          />
          <ExpenseItem
            control={control}
            title={'Other Vehicle Maintenance'}
            name={'vehicleRunningCosts.otherVehicleMaintenance'}
            value={getValues('vehicleRunningCosts.otherVehicleMaintenance')}
            {...rest}
          />
          <ExpenseItem
            control={control}
            title={'Other Vehicle Fuel'}
            name={'vehicleRunningCosts.otherVehicleFuel'}
            value={getValues('vehicleRunningCosts.otherVehicleFuel')}
            {...rest}
          />
        </Stack>
      )}

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
