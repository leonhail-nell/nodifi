import { Box, Stack, Typography } from '@mui/material';
import { UseStepperReturn } from '../../../hooks/useStepper';
import {
  ExpensesWizardStepper,
  ExpensesWizardSteps,
} from '../../../pages/CommercialAsset/Expenses/CommercialAssetExpensesWizard.page';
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
}

export const ExpensesWizardContent = ({ consumer, stepper }: ExpensesWizardContentProps) => {
  return (
    <Stack spacing={3}>
      {consumer && (
        <Box paddingX={{ xs: 2, sm: 0 }}>
          <Typography variant="body2">Enter the amount you would spend on the following per month.</Typography>
        </Box>
      )}

      <Box>
        {!consumer && <ExpenseHeading title={'Type'} value={'Monthly Total'} background />}
        {stepper.isCurrent(ExpensesWizardSteps.propertyExpenses) && <PropertyExpenses footerTotal />}
        {stepper.isCurrent(ExpensesWizardSteps.utilitiesAndCommunications) && (
          <UtilitiesAndCommunicationExpenses footerTotal />
        )}
        {stepper.isCurrent(ExpensesWizardSteps.insurances) && <InsuranceExpenses footerTotal />}
        {stepper.isCurrent(ExpensesWizardSteps.education) && <EducationExpenses footerTotal />}
        {stepper.isCurrent(ExpensesWizardSteps.vehicleRunningCosts) && <VehicleRunningCostExpenses footerTotal />}
        {stepper.isCurrent(ExpensesWizardSteps.otherGeneralLiving) && <OtherGeneralLivingExpenses footerTotal />}
      </Box>
    </Stack>
  );
};
