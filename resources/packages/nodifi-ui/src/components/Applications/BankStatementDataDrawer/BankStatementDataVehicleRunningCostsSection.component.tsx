import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataVehicleRunningCostsSectionProps = {
  data: BankStatementDataLivingExpensesSchemaType['vehicleRunningCosts'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataVehicleRunningCostsSection = ({
  data,
  bankStatementLivingExpenses,
}: BankStatementDataVehicleRunningCostsSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const vehicleRunningCostsValues = watch([
    'vehicleRunningCosts.motorVehicleRegistration',
    'vehicleRunningCosts.motorVehicleMaintenance',
    'vehicleRunningCosts.motorVehicleFuel',
    'vehicleRunningCosts.otherVehicleRegistration',
    'vehicleRunningCosts.otherVehicleMaintenance',
    'vehicleRunningCosts.otherVehicleFuel',
  ]);
  const vehicleRunningCostsTotal = useMemo(() => totalExpenses(vehicleRunningCostsValues), [vehicleRunningCostsValues]);

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Vehicle Running Costs</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(vehicleRunningCostsTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Motor Vehicle Registration'}
        control={control}
        name={'vehicleRunningCosts.motorVehicleRegistration'}
        toggleName={'vehicleRunningCosts.motorVehicleRegistrationToggle'}
        currentValue={data.motorVehicleRegistration}
      />
      <BankStatementDataTableRow
        title={'Motor Vehicle Maintenance'}
        control={control}
        name={'vehicleRunningCosts.motorVehicleMaintenance'}
        toggleName={'vehicleRunningCosts.motorVehicleMaintenanceToggle'}
        currentValue={data.motorVehicleMaintenance}
        bankStatementValue={bankStatementLivingExpenses?.motorVehicleMaintenance.value}
      />
      <BankStatementDataTableRow
        title={'Motor Vehicle Fuel'}
        control={control}
        name={'vehicleRunningCosts.motorVehicleFuel'}
        toggleName={'vehicleRunningCosts.motorVehicleFuelToggle'}
        currentValue={data.motorVehicleFuel}
      />
      <BankStatementDataTableRow
        title={'Other Vehicle Registration'}
        control={control}
        name={'vehicleRunningCosts.otherVehicleRegistration'}
        toggleName={'vehicleRunningCosts.otherVehicleRegistrationToggle'}
        currentValue={data.otherVehicleRegistration}
      />
      <BankStatementDataTableRow
        title={'Other Vehicle Maintenance'}
        control={control}
        name={'vehicleRunningCosts.otherVehicleMaintenance'}
        toggleName={'vehicleRunningCosts.otherVehicleMaintenanceToggle'}
        currentValue={data.otherVehicleMaintenance}
      />
      <BankStatementDataTableRow
        title={'Other Vehicle Fuel'}
        control={control}
        name={'vehicleRunningCosts.otherVehicleFuel'}
        toggleName={'vehicleRunningCosts.otherVehicleFuelToggle'}
        currentValue={data.otherVehicleFuel}
      />
    </>
  );
};
