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
  WeightedAverageLeaseExpiryForm,
} from '@/components';
import {
  useBusinessActivityStatementForm,
  useBusinessActivityStatementFormExport,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useStatementOfPositionForm,
  useStatementOfPositionFormExport,
  useWeightedAverageLeaseExpiryForm,
  useWeightedAverageLeaseExpiryFormExport,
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
  'FinancialScorecard' | 'BusinessPlan' | 'TenancySchedule'
>;

export const FeasibilityTool = () => {
  const { toolType } = useParams();
  const { methods: statementOfPositionMethods, store: statementOfPositionStore } = useStatementOfPositionForm();
  const {
    methods: businessActivityStatementMethods,
    store: businessActivityStatementStore,
    getValues: getBusinessActivityStatementValues,
  } = useBusinessActivityStatementForm();
  const { methods: propertyDevelopmentFundingWorksheetMethods, store: propertyDevelopmentFundingWorksheetStore } =
    usePropertyDevelopmentFundingWorksheetForm();
  const { methods: weightedAverageLeaseExpiryMethods, store: weightedAverageLeaseExpiryStore } =
    useWeightedAverageLeaseExpiryForm();

  const { handleExport: statementOfPositionExport } = useStatementOfPositionFormExport(
    statementOfPositionMethods.getValues,
    statementOfPositionMethods.handleSubmit
  );
  const { handleExport: businessActivityStatementExport } = useBusinessActivityStatementFormExport(
    getBusinessActivityStatementValues
  );
  const { handleExport: propertyDevelopmentFundingWorksheetExport } = usePropertyDevelopmentFundingWorksheetFormExport(
    propertyDevelopmentFundingWorksheetMethods.getValues,
    propertyDevelopmentFundingWorksheetMethods.handleSubmit
  );

  const { handleExport: weightedAverageLeaseExpiryExport } = useWeightedAverageLeaseExpiryFormExport(
    weightedAverageLeaseExpiryMethods.getValues,
    weightedAverageLeaseExpiryMethods.handleSubmit
  );

  const navigate = useNavigate();

  const AvailableTools: Record<
    AvailableToolsType,
    {
      title: TypeOfCalculatorsEnumsCalculatorType;
      handleSave: () => void;
      Component: () => ReactNode;
    }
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
      ['WeightedAverageLeaseExpiry']: {
        title: CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry,
        handleSave: weightedAverageLeaseExpiryStore,
        Component: () => (
          <FormProvider {...weightedAverageLeaseExpiryMethods}>
            <WeightedAverageLeaseExpiryForm />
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
      weightedAverageLeaseExpiryMethods,
      weightedAverageLeaseExpiryStore,
    ]
  );

  const statementOfPositionExportDisabled =
    statementOfPositionMethods.getValues('input.name') === '' ||
    statementOfPositionMethods.getValues('input.description') === '';

  const propertyDevelopmentExportDisabled =
    Object.keys(propertyDevelopmentFundingWorksheetMethods.formState.errors).length > 0 ||
    propertyDevelopmentFundingWorksheetMethods.getValues('input.calculatorName') === '';

  const businessActivityStatementExportDisabled = getBusinessActivityStatementValues('input.name') === '';

  const weightedAverageLeaseExpiryExportDisabled =
    true || weightedAverageLeaseExpiryMethods.getValues('input.name') === ''; // Disable export button until endpoint is available

  const ExportTools: Record<
    AvailableToolsType,
    {
      handleExport: () => void;
      exportDisabled: boolean;
    }
  > = useMemo(
    () => ({
      ['StatementOfPosition']: {
        exportDisabled: statementOfPositionExportDisabled,
        handleExport: statementOfPositionExport,
      },
      ['BusinessActivityStatement']: {
        exportDisabled: businessActivityStatementExportDisabled,
        handleExport: businessActivityStatementExport,
      },
      ['PropertyDevelopmentFundingWorksheet']: {
        exportDisabled: propertyDevelopmentExportDisabled,
        handleExport: propertyDevelopmentFundingWorksheetExport,
      },
      ['WeightedAverageLeaseExpiry']: {
        exportDisabled: weightedAverageLeaseExpiryExportDisabled,
        handleExport: weightedAverageLeaseExpiryExport,
      },
    }),
    [
      propertyDevelopmentFundingWorksheetExport,
      propertyDevelopmentExportDisabled,
      statementOfPositionExport,
      statementOfPositionExportDisabled,
      businessActivityStatementExport,
      businessActivityStatementExportDisabled,
      weightedAverageLeaseExpiryExport,
      weightedAverageLeaseExpiryExportDisabled,
    ]
  );

  const { title, handleSave, Component } = AvailableTools[toPascalCase(toolType || '') as AvailableToolsType];

  const { handleExport, exportDisabled } = ExportTools[toPascalCase(toolType || '') as AvailableToolsType];

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: exportDisabled,
      },
    ];
  }, [handleExport, exportDisabled]);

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
