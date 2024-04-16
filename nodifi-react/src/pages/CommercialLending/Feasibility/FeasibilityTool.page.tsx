import {
  BASCalculatorForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PropertyDevelopmentFundingWorksheetForm,
  StatementOfPositionForm,
} from '@/components';
import {
  useBusinessActivityStatementForm,
  usePropertyDevelopmentFundingWorksheetForm,
  useStatementOfPositionForm,
} from '@/hooks';
import {
  CalculatorsEnumsCalculatorType,
  KeyOfCalculatorsEnumsCalculatorType,
  TypeOfCalculatorsEnumsCalculatorType,
} from '@/types/enums';
import { toPascalCase } from '@/utils';
import { ReactNode, useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type AvailableToolsType = Exclude<
  KeyOfCalculatorsEnumsCalculatorType,
  'FinancialScorecard' | 'BusinessPlan' | 'TenancySchedule' | 'WeightedAverageLeaseExpiry'
>;

export const FeasibilityTool = () => {
  const { toolType } = useParams();
  const { methods: statementOfPositionMethods, store: statementOfPositionStore } = useStatementOfPositionForm();
  const { methods: businessActivityStatementMethods, store: businessActivityStatementStore } =
    useBusinessActivityStatementForm();
  const { methods: propertyDevelopmentFundingWorksheetMethods, store: propertyDevelopmentFundingWorksheetStore } =
    usePropertyDevelopmentFundingWorksheetForm();

  const navigate = useNavigate();

  const AvailableTools: Record<
    AvailableToolsType,
    { title: TypeOfCalculatorsEnumsCalculatorType; handleSave: () => void; Component: () => ReactNode }
  > = useMemo(
    () => ({
      ['StatementOfPosition']: {
        title: CalculatorsEnumsCalculatorType.StatementOfPosition,
        handleSave: statementOfPositionStore,
        Component: () => (
          <FormProvider {...statementOfPositionMethods}>
            <StatementOfPositionForm />
          </FormProvider>
        ),
      },
      ['BusinessActivityStatement']: {
        title: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
        handleSave: businessActivityStatementStore,
        Component: () => (
          <FormProvider {...businessActivityStatementMethods}>
            <BASCalculatorForm />
          </FormProvider>
        ),
      },

      ['PropertyDevelopmentFundingWorksheet']: {
        title: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
        handleSave: propertyDevelopmentFundingWorksheetStore,
        Component: () => (
          <FormProvider {...propertyDevelopmentFundingWorksheetMethods}>
            <PropertyDevelopmentFundingWorksheetForm />
          </FormProvider>
        ),
      },
    }),
    [
      statementOfPositionMethods,
      statementOfPositionStore,
      businessActivityStatementMethods,
      businessActivityStatementStore,
      propertyDevelopmentFundingWorksheetMethods,
      propertyDevelopmentFundingWorksheetStore,
    ]
  );

  const { title, handleSave, Component } = AvailableTools[toPascalCase(toolType || '') as AvailableToolsType];

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <PageTitle title={title} />
      </PageHeader>

      <PageContent>
        <Component />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(-1),
        }}
      />
    </PageContainer>
  );
};
