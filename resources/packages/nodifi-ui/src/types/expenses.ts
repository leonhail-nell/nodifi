import { ExpensesWizardSteps } from '../constants';

export type ExpenseStep = {
  stepName: ExpensesWizardStepsType;
  subtitle: string;
};

export type ExpensesWizardStepsType = keyof typeof ExpensesWizardSteps;

export type ExpensesWizardStepper = {
  [Key in ExpensesWizardStepsType]: ExpenseStep;
};
