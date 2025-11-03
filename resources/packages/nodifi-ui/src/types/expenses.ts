import { ExpensesWizardSteps } from '../constants';

export type ExpenseStep = {
  stepName: ExpensesWizardStepsType;
  subtitle: string;
  shouldSkip?: boolean;
};

export type ExpensesWizardStepsType = keyof typeof ExpensesWizardSteps;

export type ExpensesWizardStepper = {
  [Key in ExpensesWizardStepsType]: ExpenseStep;
};

export type DisplayableExpenses = {
  dependantExpenses: boolean;
  ownerOccupiedExpenses: boolean;
  investmentPropertyExpenses: boolean;
  propertyExpenses: boolean;
  vehicleExpenses: boolean;
  otherVehicleExpenses: boolean;
  anyVehicleExpenses: boolean;
};
