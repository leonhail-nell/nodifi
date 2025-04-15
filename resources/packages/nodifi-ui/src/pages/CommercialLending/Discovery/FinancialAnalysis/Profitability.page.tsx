import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { Box, FormControlLabel, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  AnalysisTableHeader,
  CheckboxField,
  EbitdaChart,
  FormulaDrawer,
  GrossProfitMarginChart,
  NetProfitMarginChart,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  ReturnOnTotalAssetsChart,
  ReturnOnTotalEquityChart,
  RevenueGrowthChart,
  StyledTableRow,
  TextEditorField,
} from '../../../../components';
import { Modal } from '../../../../constants';
import {
  useBusiness,
  useFinancialAnalysis,
  useModal,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';
import { FinancialAnalysisTableData } from '../../../../types';

export const ProfitabilityTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period?.period2?.dataType === CalculatorsFinancialScorecardsEnumsDataType.Annualised,
        })) || [],
      rows: [
        {
          label: 'Revenue Growth %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.revenueGrowth !== null ? `${period.revenueGrowth}%` : '',
            })) || [],
        },
        {
          label: 'Gross Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.grossProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Net Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.netProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Return on Total Assets %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnAssets !== null ? `${period.returnOnAssets}%` : '',
            })) || [],
        },
        {
          label: 'Return on Total Equity %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnEquity !== null ? `${period.returnOnEquity}%` : '',
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table aria-label="collapsible table" id="securities-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <StyledTableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Profitability Ratios</Typography>
            </TableCell>
          </StyledTableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {value.value}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const Profitability = () => {
  const { application, node: nodeId } = useParams();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, watch, handleSubmit } = useFormContext<EditFinancialAnalysisSchemaType>();
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        icon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);
  const calculator = useMemo(
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
  );
  const financialAnalysis = useFinancialAnalysis(application, calculator);

  const profitabilityCharts = watch('profitabilityCharts');

  const notification = useNotifications();
  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          {
            application,
            calculator,
            data,
          },
          {
            onSuccess: () =>
              notification.addNotification({
                title: 'Successfully Saved',
                severity: 'success',
              }),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, calculator, handleSubmit, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('profitability');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Profitability'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography variant="small">
            Overview of the Profitability and the trends over past financial periods. Images from financial spreading
            can be inserted as a summary. Commentary to highlight key trends that provide the context for any changes.
          </Typography>

          <ProfitabilityTable data={financialAnalysis.data?.profitabilityData} />

          <Stack spacing={2}>
            <Typography variant="h6">Charts</Typography>

            <Box>
              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Revenue Growth %'}
                data-testid={'profitabilityCharts.revenueGrowth'}
                control={<CheckboxField control={control} name={'profitabilityCharts.revenueGrowth'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Gross Profit Margin %'}
                data-testid={'profitabilityCharts.grossProfitMargin'}
                control={<CheckboxField control={control} name={'profitabilityCharts.grossProfitMargin'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Net Profit Margin %'}
                data-testid={'profitabilityCharts.netProfitMargin'}
                control={<CheckboxField control={control} name={'profitabilityCharts.netProfitMargin'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'EBITDA'}
                data-testid={'profitabilityCharts.ebitda'}
                control={<CheckboxField control={control} name={'profitabilityCharts.ebitda'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Return on Total Assets %'}
                data-testid={'profitabilityCharts.returnOnTotalAssets'}
                control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalAssets'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Return on Total Equity'}
                data-testid={'profitabilityCharts.returnOnTotalEquity'}
                control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalEquity'} />}
              />
            </Box>

            {profitabilityCharts.revenueGrowth && (
              <RevenueGrowthChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.revenueGrowth !== null)}
              />
            )}

            {profitabilityCharts.grossProfitMargin && (
              <GrossProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
            )}

            {profitabilityCharts.netProfitMargin && (
              <NetProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
            )}

            {profitabilityCharts.ebitda && <EbitdaChart data={financialAnalysis.data?.profitabilityData} />}

            {profitabilityCharts.returnOnTotalAssets && (
              <ReturnOnTotalAssetsChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnAssets !== null)}
              />
            )}

            {profitabilityCharts.returnOnTotalEquity && (
              <ReturnOnTotalEquityChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnEquity !== null)}
              />
            )}

            <Controller
              control={control}
              name={'profitabilityComments'}
              render={({ field }) => (
                <TextEditorField
                  {...field}
                  editable={true}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          </Stack>
        </Stack>
      </PageContent>

      <FormulaDrawer />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: updateFinancialAnalysisIsLoading,
          },
        }}
      />
    </PageContainer>
  );
};
