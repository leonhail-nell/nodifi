import {
  BASCalculatorForm,
  DeleteDialog,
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
  mapWithIndexAndFilterInvalidRows,
  useBusinessActivityStatementForm,
  useBusinessActivityStatementFormExport,
  useDeleteCalculator,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useStatementOfPositionForm,
  useStatementOfPositionFormExport,
  useWeightedAverageLeaseExpiryForm,
  useWeightedAverageLeaseExpiryFormExport,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { CalculatorsEnumsCalculatorType, KeyOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { toPascalCase } from '@/utils';
import { Delete } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { ReactNode, useCallback, useMemo, useState } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type AvailableToolsType = Exclude<
  KeyOfCalculatorsEnumsCalculatorType,
  'FinancialScorecard' | 'BusinessPlan' | 'TenancySchedule'
>;

export const FeasibilityTool = () => {
  const { application, toolType, calculator } = useParams();
  const [deleteDialogOpen, setDeleteDialogOpen] = useState(false);

  const notification = useNotifications();
  const { mutate: deleteCalculator } = useDeleteCalculator();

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
      title: string;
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
        title: 'BAS Profit Calculator',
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

  const statementOfPositionExportDisabled = statementOfPositionMethods.getValues('input.parties').length < 1;

  const propertyDevelopmentExportDisabled =
    mapWithIndexAndFilterInvalidRows(propertyDevelopmentFundingWorksheetMethods.getValues('input.properties')).length <
      1 || propertyDevelopmentFundingWorksheetMethods.getValues('input.calculatorName') === '';

  const businessActivityStatementExportDisabled = getBusinessActivityStatementValues('input.name') === '';

  const weightedAverageLeaseExpiryExportDisabled = weightedAverageLeaseExpiryMethods.getValues('input.name') === '';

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

  const handleDelete = useCallback(() => {
    deleteCalculator(
      { application, calculator },
      {
        onError: () => {
          notification.addNotification({
            title: `Failed to delete ${title}`,
            severity: 'error',
          });
        },
        onSettled: () => {
          setDeleteDialogOpen(false);
          navigate('../../../');
        },
      }
    );
  }, [application, deleteCalculator, calculator, notification, navigate, title]);

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Feasibility'}
          buttonProps={{ onClick: () => navigate(calculator ? '../../../' : '../../') }}
        />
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
          onClick: () => navigate(calculator ? '../../../' : '../../'),
        }}
        tertiaryAction={
          (calculator && {
            text: 'Delete',
            onClick: () => setDeleteDialogOpen(true),
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }) ||
          undefined
        }
      />

      <DeleteDialog
        title={`Delete ${title}`}
        onDelete={handleDelete}
        onClose={() => setDeleteDialogOpen(false)}
        onCancel={() => setDeleteDialogOpen(false)}
        open={deleteDialogOpen}
      >
        <Stack spacing={4}>
          <Typography>
            Are you sure you want to delete this {title} Calculator? This action can not be undone.
          </Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
