import LastPageOutlined from '@mui/icons-material/LastPageOutlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { IconButton, Stack, Typography } from '@mui/material';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useMemo } from 'react';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LenderLogo } from '../common/LenderLogo.component';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import dealsData from './DealsSummaryMockData.json';
import { KeyDates } from './KeyDates.component';
import { SummaryContactsTable } from './SummaryContactsTable.component';

type purchaseDataType = {
  description: string;
  purchasePrice: string;
  depositTrade: string;
  amountRequired: string;
};

export const DealsSummaryContent = () => {
  const { data } = dealsData;
  const purchaseData = [
    {
      description: 'New 2023 Mailbu Boat Trailer',
      purchasePrice: '$99,999,999.99',
      depositTrade: '$99,999,999.99',
      amountRequired: '$99,999,999.99',
    },
    {
      description: 'New 2023 Mailbu Boat Trailer',
      purchasePrice: '$99,999,999.99',
      depositTrade: '$99,999,999.99',
      amountRequired: '$99,999,999.99',
    },
    {
      description: 'New 2023 Mailbu Boat Trailer',
      purchasePrice: '$99,999,999.99',
      depositTrade: '$99,999,999.99',
      amountRequired: '$99,999,999.99',
    },
  ];

  const columnHelper = createColumnHelper<purchaseDataType>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<purchaseDataType, any>[]>(
    () => [
      columnHelper.accessor('description', {
        id: 'description',
        header: 'Description',
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('purchasePrice', {
        id: 'purchasePrice',
        header: 'Purchase Price',
        size: 200,
        footer: () => '$99,999,999.99',
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('depositTrade', {
        id: 'depositTrade',
        header: 'Deposit/Trade',
        size: 200,
        footer: () => '$99,999,999.99',
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('amountRequired', {
        id: 'amountRequired',
        header: 'Amount Required',
        size: 200,
        footer: () => '$99,999,999.99',
        meta: {
          textOverflow: true,
        },
      }),
    ],
    [columnHelper]
  );

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Deals Summary</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <PlaceOutlined />
          </IconButton>
          <KeyValue keyText={'Settlement Date'} valueText={data.settlementDate} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <LastPageOutlined />
          </IconButton>
          <KeyValue keyText={'Maturity Date'} valueText={data.maturityDate} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <MonetizationOnOutlined />
          </IconButton>
          <KeyValue keyText={'Total Commission'} valueText={data.totalCommission} />
        </Stack>
      </LayoutGrid>

      <Typography variant={'h4'}>Loan Details Summary</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 2 }}>
        {data.loanDetailsSummary.lender && (
          <LenderLogo
            slug={data.loanDetailsSummary.lender}
            name={data.loanDetailsSummary.lender}
            maxWidth={200}
            maxHeight={25}
          />
        )}
        <KeyValue keyText={'Lender Reference'} valueText={data.loanDetailsSummary.lenderReference} />
        <KeyValue keyText={'Total Amount Financed'} valueText={data.loanDetailsSummary.totalAmountFinance} />
        <KeyValue keyText={'Regular Repayment (ex AKF)'} valueText={data.loanDetailsSummary.regularRepayment} />
        <KeyValue keyText={'Loan Term'} valueText={data.loanDetailsSummary.loanTerm} />
        <KeyValue keyText={'Balloon Value'} valueText={data.loanDetailsSummary.balloon} />
      </LayoutGrid>

      <Typography variant={'h4'}>Purchases Summary</Typography>
      <NodifiTable data={purchaseData} columns={columns} showFooter />

      <Typography variant={'h4'}>Contacts</Typography>
      <SummaryContactsTable data={data.tableData} />

      <KeyDates data={data.keyDates} />
    </Stack>
  );
};
