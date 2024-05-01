import {
  CheckboxField,
  DebtToAssetsChart,
  DebtToEbitdaoChart,
  DebtToEquityChart,
  InterestCoverChart,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
  TextEditorField,
} from '@/components';
import { EditFinancialAnalysisSchemaType } from '@/components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';
import { useBusiness, useFinancialAnalysis, useNode, useRoleTree, useUpdateFinancialAnalysis } from '@/hooks';
import { useNotifications } from '@/providers';
import { FinancialAnalysisTableData } from '@/types';
import {
  Box,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';

export const ExistingServicingRatiosTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['fundingAndServicing']['data'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers: data?.map((period) => period.year) || [],
      rows: [
        {
          label: 'Debt To Assets',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToAssets),
            })) || [],
        },
        {
          label: 'Debt To Equity',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEquity),
            })) || [],
        },
        {
          label: 'Debt to EBITDAO',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEbitdao),
            })) || [],
        },
        {
          label: 'Interest Cover ("ICR")',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.interestCover),
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="existing-service-ratios-table">
        <TableHead>
          <TableRow sx={{ cursor: 'auto' }}>
            <TableCell width={250}>&nbsp;</TableCell>
            {transformedData.headers.map((header, index) => (
              <TableCell key={index} align={'right'}>
                {header}
              </TableCell>
            ))}
          </TableRow>
        </TableHead>
        <TableBody>
          <TableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Existing Servicing Ratios</Typography>
            </TableCell>
          </TableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {Number(value.value).toFixed(2)}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const FundingAndDebtServicing = () => {
  const { mutate: updateFinancialAnalysis } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const navigate = useNavigate();
  const financialAnalysis = useFinancialAnalysis(
    application,
    business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId
  );

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator: business.data?.financialScorecardId, data },
          {
            onSuccess: () => navigate('../business-value'),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log('Financial analysis, profitability', errors)
    )();
  }, [application, business, handleSubmit, navigate, notification, updateFinancialAnalysis]);

  const fundingAndServicingCharts = watch('fundingAndServicingCharts');

  useEffect(() => {
    setCurrentTab('funding-debt-servicing');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Funding and Debt Servicing'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <ExistingServicingRatiosTable data={financialAnalysis.data?.fundingAndServicingData} />

          <Typography variant="h6">Charts</Typography>

          <Box>
            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt To Assets'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToAssets'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt to Equity'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEquity'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt to EBITDAO'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEbitdao'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Interest Cover'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.interestCover'} />}
            />
          </Box>

          {fundingAndServicingCharts.debtToAssets && (
            <DebtToAssetsChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.debtToEquity && (
            <DebtToEquityChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.debtToEbitdao && (
            <DebtToEbitdaoChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.interestCover && (
            <InterestCoverChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          <Controller
            control={control}
            name={'fundingAndServicingComments'}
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
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
