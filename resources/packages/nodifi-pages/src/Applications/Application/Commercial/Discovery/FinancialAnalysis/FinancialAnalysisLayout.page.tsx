import { Stack, Tab, Tabs } from '@mui/material';
import {
  EditFinancialAnalysisSchemaType,
  useFinancialAnalysis,
  useNode,
  useRoleTree,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo, useRef, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Outlet } from 'react-router';

const FinancialAnalysisLayout = () => {
  const [currentTab, setCurrentTab] = useState<string | false>(false);
  const ref = useRef<HTMLDivElement>(null);
  const { application, node: nodeId } = useValidatedParams(['application', 'node']);
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const financialAnalysis = useFinancialAnalysis(
    application,
    node?.meta?.financialScorecardId ?? roleTree?.financialScorecardId
  );

  const methods = useForm<EditFinancialAnalysisSchemaType>({
    defaultValues: {
      id: '',
      profitabilityCharts: {
        revenueGrowth: false,
        grossProfitMargin: false,
        netProfitMargin: false,
        ebitda: false,
        returnOnTotalAssets: false,
        returnOnTotalEquity: false,
      },
      profitabilityComments: '',
      cashFlowCharts: {
        receivableDays: false,
        inventoryDays: false,
        payableDays: false,
        workingCapitalDays: false,
      },
      cashFlowComments: '',
      fundingAndServicingCharts: {
        debtToAssets: false,
        debtToEquity: false,
        debtToEbitda: false,
        interestCover: false,
      },
      fundingAndServicingComments: '',
      businessValue: '',
      industryAnalysis: '',
      indicativeValuation: [],
      observations: '',
    },
    ...(financialAnalysis.isSuccess ? { values: financialAnalysis.data } : {}),
  });

  const tabs = useMemo(
    () => [
      {
        label: 'Profitability',
        to: './profitability',
        value: 'profitability',
      },
      {
        label: 'Cash Flow',
        to: './cash-flow',
        value: 'cash-flow',
      },
      {
        label: 'Funding & Debt Servicing',
        to: './funding-debt-servicing',
        value: 'funding-debt-servicing',
      },
      {
        label: 'Business Value',
        to: './business-value',
        value: 'business-value',
      },
      {
        label: 'Industry Analysis',
        to: './industry-analysis',
        value: 'industry-analysis',
      },
      {
        label: 'Observations',
        to: './observations',
        value: 'observations',
      },
    ],
    []
  );

  const handleChangeTab = useCallback(
    (value: string) => {
      ref.current?.scrollIntoView({ behavior: 'smooth' });
      setCurrentTab(value);
    },
    [setCurrentTab, ref]
  );

  return (
    <Stack height={'auto'} ref={ref}>
      <Stack
        direction="row"
        justifyContent="space-between"
        sx={{
          borderBottom: 1,
          borderColor: 'divider',
          position: 'sticky',
          top: 0,
          backgroundColor: 'white',
          zIndex: 20,
        }}
      >
        <Tabs value={currentTab} onChange={(_, value) => handleChangeTab(value)}>
          {tabs.map((tab) => (
            <Tab
              key={tab.value}
              label={tab.label}
              data-testid={`${tab.value}-tab`}
              component={Link}
              to={tab.to}
              value={tab.value}
            />
          ))}
        </Tabs>
      </Stack>
      <FormProvider {...methods}>
        <Outlet context={[setCurrentTab]} />
      </FormProvider>
    </Stack>
  );
};

export default FinancialAnalysisLayout;
