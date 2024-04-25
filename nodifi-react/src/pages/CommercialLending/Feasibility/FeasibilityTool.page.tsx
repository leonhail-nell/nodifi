import {
  BASCalculatorForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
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
    {
      title: TypeOfCalculatorsEnumsCalculatorType;
      handleSave: () => void;
      handleExport?: () => void;
      exportDisabled: boolean;
      Component: () => ReactNode;
    }
  > = useMemo(
    () => ({
      ['StatementOfPosition']: {
        title: CalculatorsEnumsCalculatorType.StatementOfPosition,
        handleSave: statementOfPositionStore,
        exportDisabled: true,
        Component: () => (
          <FormProvider {...statementOfPositionMethods}>
            <StatementOfPositionForm />
          </FormProvider>
        ),
      },
      ['BusinessActivityStatement']: {
        title: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
        handleSave: businessActivityStatementStore,
        exportDisabled: businessActivityStatementMethods.getValues('input.name') === '',
        Component: () => (
          <FormProvider {...businessActivityStatementMethods}>
            <BASCalculatorForm />
          </FormProvider>
        ),
      },

      ['PropertyDevelopmentFundingWorksheet']: {
        title: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
        handleSave: propertyDevelopmentFundingWorksheetStore,
        exportDisabled:
          Object.keys(propertyDevelopmentFundingWorksheetMethods.formState.errors).length > 0 ||
          propertyDevelopmentFundingWorksheetMethods.getValues('input.calculatorName') === '',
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

  const { title, handleSave, handleExport, exportDisabled, Component } =
    AvailableTools[toPascalCase(toolType || '') as AvailableToolsType];

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport ?? (() => {}),
        variant: 'light',
        disabled: exportDisabled || !handleExport,
      },
    ];
  }, [exportDisabled, handleExport]);

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Feasibility'} buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle title={title} actions={pageTitleActions} />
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
