import { Divider, Stack } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import currency from 'currency.js';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { DisplayableExpenses } from '../../../types';
import { EducationExpenses } from './EducationExpenses.component';
import { ExpenseHeading } from './ExpenseHeading.component';
import { InsuranceExpenses } from './InsuranceExpenses.component';
import { OtherGeneralLivingExpenses } from './OtherGeneralLivingExpenses.component';
import { PropertyExpenses } from './PropertyExpenses.component';
import { UtilitiesAndCommunicationExpenses } from './UtilitiesAndCommunicationExpenses.component';
import { VehicleRunningCostExpenses } from './VehicleRunningCostExpenses.component';

export type ExpensesProps = {
  headerTotal?: boolean;
  footerTotal?: boolean;
  indent?: boolean;
  readonly?: boolean;
  displayableExpenses?: DisplayableExpenses;
};

export const MonthlyLivingExpenses = ({
  hideHeaderTotal = false,
  displayableExpenses,
}: {
  hideHeaderTotal?: boolean;
  displayableExpenses?: DisplayableExpenses;
}) => {
  const methods = useFormContext<ExpensesSchemaType>();

  const values = methods.watch([
    'propertyExpenses',
    'utilitiesAndCommunications',
    'insurances',
    'education',
    'vehicleRunningCosts',
    'otherGeneralLiving',
  ]);

  // Adds all values from the form and returns a formatted currency string
  const totalExpenses = useMemo(() => {
    return formatCurrency(
      values.reduce(
        (acc, curr) =>
          acc.add(
            currency(
              Object.values(curr).reduce((acc, curr) => {
                return acc.add(currency(curr));
              }, currency(0))
            )
          ),
        currency(0, { precision: 0 })
      )
    );
  }, [values]);

  return (
    <Stack divider={<Divider />}>
      {!hideHeaderTotal && <ExpenseHeading title={'Total'} value={totalExpenses} background />}

      <ExpenseHeading
        title={'Type'}
        value={'Monthly Total'}
        background
        sx={{ position: 'sticky', top: 0, zIndex: 1 }}
      />

      {displayableExpenses?.propertyExpenses && (
        <PropertyExpenses headerTotal indent displayableExpenses={displayableExpenses} />
      )}

      <UtilitiesAndCommunicationExpenses headerTotal indent />

      <InsuranceExpenses headerTotal indent displayableExpenses={displayableExpenses} />

      <EducationExpenses headerTotal indent displayableExpenses={displayableExpenses} />

      {displayableExpenses?.anyVehicleExpenses && (
        <VehicleRunningCostExpenses headerTotal indent displayableExpenses={displayableExpenses} />
      )}

      <OtherGeneralLivingExpenses headerTotal indent />

      <ExpenseHeading title={'Total'} value={totalExpenses} background />
    </Stack>
  );
};
