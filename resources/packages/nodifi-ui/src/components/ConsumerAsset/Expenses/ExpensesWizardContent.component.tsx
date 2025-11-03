import { Box, Stack, Typography } from '@mui/material';
import { ExpensesWizardSteps } from '../../../constants';
import { UseStepperReturn } from '../../../hooks/useStepper';
import { DisplayableExpenses, ExpensesWizardStepper } from '../../../types';
import { EducationExpenses } from '../../Blocks/Expenses/EducationExpenses.component';
import { ExpenseHeading } from '../../Blocks/Expenses/ExpenseHeading.component';
import { InsuranceExpenses } from '../../Blocks/Expenses/InsuranceExpenses.component';
import { OtherGeneralLivingExpenses } from '../../Blocks/Expenses/OtherGeneralLivingExpenses.component';
import { PropertyExpenses } from '../../Blocks/Expenses/PropertyExpenses.component';
import { UtilitiesAndCommunicationExpenses } from '../../Blocks/Expenses/UtilitiesAndCommunicationExpenses.component';
import { VehicleRunningCostExpenses } from '../../Blocks/Expenses/VehicleRunningCostExpenses.component';

interface ExpensesWizardContentProps {
  consumer?: boolean;
  stepper: UseStepperReturn<ExpensesWizardStepper>;
  displayableExpenses?: DisplayableExpenses;
}

export const ExpensesWizardContent = ({ consumer, stepper, displayableExpenses }: ExpensesWizardContentProps) => {
  return (
    <Stack spacing={3}>
      {consumer && (
        <Box paddingX={{ xs: 2, sm: 0 }}>
          <Typography variant="body2">Enter the amount you would spend on the following per month.</Typography>
        </Box>
      )}

      <Box>
        {!consumer && <ExpenseHeading title={'Type'} value={'Monthly Total'} background />}
        {stepper.isCurrent(ExpensesWizardSteps.propertyExpenses) && (
          <PropertyExpenses footerTotal displayableExpenses={displayableExpenses} />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.utilitiesAndCommunications) && (
          <UtilitiesAndCommunicationExpenses footerTotal />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.insurances) && (
          <InsuranceExpenses footerTotal displayableExpenses={displayableExpenses} />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.education) && (
          <EducationExpenses footerTotal displayableExpenses={displayableExpenses} />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.vehicleRunningCosts) && (
          <VehicleRunningCostExpenses footerTotal displayableExpenses={displayableExpenses} />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.otherGeneralLiving) && <OtherGeneralLivingExpenses footerTotal />}
      </Box>
    </Stack>
  );
};
