import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataOtherGeneralLivingSectionProps = {
  data: BankStatementDataLivingExpensesSchemaType['otherGeneralLiving'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataOtherGeneralLivingSection = ({
  data,
  bankStatementLivingExpenses,
}: BankStatementDataOtherGeneralLivingSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const otherGeneralLivingValues = watch([
    'otherGeneralLiving.groceriesFoodAndAlcohol',
    'otherGeneralLiving.clothingAndPersonalCare',
    'otherGeneralLiving.medicalAndHealth',
    'otherGeneralLiving.recreationAndEntertainment',
    'otherGeneralLiving.holidaysAndTravel',
    'otherGeneralLiving.gambling',
    'otherGeneralLiving.publicTransportAndParking',
    'otherGeneralLiving.petCare',
    'otherGeneralLiving.familyMaintenance',
    'otherGeneralLiving.otherGeneralLiving',
  ]);
  const otherGeneralLivingTotal = useMemo(() => totalExpenses(otherGeneralLivingValues), [otherGeneralLivingValues]);

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Other General Living</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(otherGeneralLivingTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Groceries, Food, and Alcohol'}
        control={control}
        name="otherGeneralLiving.groceriesFoodAndAlcohol"
        toggleName="otherGeneralLiving.groceriesFoodAndAlcoholToggle"
        currentValue={data.groceriesFoodAndAlcohol}
        bankStatementValue={bankStatementLivingExpenses?.groceriesFoodAndAlcohol.value}
      />
      <BankStatementDataTableRow
        title="Clothing and Personal care"
        control={control}
        name="otherGeneralLiving.clothingAndPersonalCare"
        toggleName="otherGeneralLiving.clothingAndPersonalCareToggle"
        currentValue={data.clothingAndPersonalCare}
        bankStatementValue={bankStatementLivingExpenses?.clothingAndPersonalCare.value}
      />
      <BankStatementDataTableRow
        title="Medical and Health"
        control={control}
        name="otherGeneralLiving.medicalAndHealth"
        toggleName="otherGeneralLiving.medicalAndHealthToggle"
        currentValue={data.medicalAndHealth}
        bankStatementValue={bankStatementLivingExpenses?.medicalAndHealth.value}
      />
      <BankStatementDataTableRow
        title="Recreation and entertainment"
        control={control}
        name="otherGeneralLiving.recreationAndEntertainment"
        toggleName="otherGeneralLiving.recreationAndEntertainmentToggle"
        currentValue={data.recreationAndEntertainment}
        bankStatementValue={bankStatementLivingExpenses?.recreationAndEntertainment.value}
      />
      <BankStatementDataTableRow
        title="Holidays and Travel"
        control={control}
        name="otherGeneralLiving.holidaysAndTravel"
        toggleName="otherGeneralLiving.holidaysAndTravelToggle"
        currentValue={data.holidaysAndTravel}
        bankStatementValue={bankStatementLivingExpenses?.holidaysAndTravel.value}
      />
      <BankStatementDataTableRow
        title="Gambling"
        control={control}
        name="otherGeneralLiving.gambling"
        toggleName="otherGeneralLiving.gamblingToggle"
        currentValue={data.gambling}
        bankStatementValue={bankStatementLivingExpenses?.gambling.value}
      />
      <BankStatementDataTableRow
        title="Public Transport and Parking"
        control={control}
        name="otherGeneralLiving.publicTransportAndParking"
        toggleName="otherGeneralLiving.publicTransportAndParkingToggle"
        currentValue={data.publicTransportAndParking}
        bankStatementValue={bankStatementLivingExpenses?.publicTransportAndParking.value}
      />
      <BankStatementDataTableRow
        title="Pet Care"
        control={control}
        name="otherGeneralLiving.petCare"
        toggleName="otherGeneralLiving.petCareToggle"
        currentValue={data.petCare}
        bankStatementValue={bankStatementLivingExpenses?.petCare.value}
      />
      <BankStatementDataTableRow
        title="Family Maintenance"
        control={control}
        name="otherGeneralLiving.familyMaintenance"
        toggleName="otherGeneralLiving.familyMaintenanceToggle"
        currentValue={data.familyMaintenance}
      />
      <BankStatementDataTableRow
        title="Other General Living"
        control={control}
        name="otherGeneralLiving.otherGeneralLiving"
        toggleName="otherGeneralLiving.otherGeneralLivingToggle"
        currentValue={data.otherGeneralLiving}
        bankStatementValue={bankStatementLivingExpenses?.otherGeneralLiving.value}
      />
    </>
  );
};
