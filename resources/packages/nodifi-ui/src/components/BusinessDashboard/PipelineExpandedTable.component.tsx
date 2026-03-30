import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';

import { DateFormat } from '../../constants';
import { KeyValue } from '../common/KeyValue.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

type TableRow =
  | App.Crm.Dashboard.Data.Responses.PipelineExpandedBrokerData
  | App.Crm.Dashboard.Data.Responses.PipelineExpandedDealData;

const isBrokerRow = (row: TableRow): row is App.Crm.Dashboard.Data.Responses.PipelineExpandedBrokerData =>
  'deals' in row;

const ExGSTHeader = ({ label }: { label: string }) => (
  <Stack>
    <span>{label}</span>
    <Typography variant="caption" color="text.secondary" fontWeight={400}>
      ex GST
    </Typography>
  </Stack>
);

export const PipelineExpandedTable = ({
  data,
  shouldGroupByBroker = false,
  hasEstimatedSettlementDate = false,
}: {
  data: App.Crm.Dashboard.Data.Responses.PipelineExpandedData;
  shouldGroupByBroker: boolean;
  hasEstimatedSettlementDate?: boolean;
}) => {
  const columnHelper = createColumnHelper<TableRow>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns: ColumnDef<TableRow, any>[] = [
    columnHelper.accessor('enquiryNumber', {
      header: 'Enquiry Number',
      minSize: 200,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.brokerName}</Typography>
        ) : (
          row.original.enquiryNumber
        ),
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('dealName', {
      header: 'Deal Name',
      minSize: 200,
      cell: ({ row }) => (isBrokerRow(row.original) ? null : row.original.dealName),
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('settlementDate', {
      header: hasEstimatedSettlementDate ? 'Estimated Settlement Date' : 'Settlement Date',
      size: hasEstimatedSettlementDate ? 190 : 140,
      cell: ({ row }) => {
        if (isBrokerRow(row.original)) return null;
        const value = row.original.settlementDate;
        return value ? format(new Date(value), DateFormat.DAY_MONTH_YEAR) : '-';
      },
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('lender', {
      header: 'Lender',
      size: 120,
      cell: ({ row }) =>
        !isBrokerRow(row.original) && row.original.lender ? (
          <LenderLogo slug={row.original.lender.slug} name={row.original.lender.name} maxWidth={100} maxHeight={20} />
        ) : null,
    }),
    columnHelper.accessor('lenderReference', {
      header: 'Lender Reference',
      size: 140,
      cell: ({ row }) => (isBrokerRow(row.original) ? null : row.original.lenderReference),
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('originationFee', {
      header: () => <ExGSTHeader label="Origination Fee" />,
      size: 140,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.totalOriginationFee.currency}</Typography>
        ) : (
          row.original.originationFee.currency
        ),
      meta: { align: 'right', textOverflow: true },
    }),
    columnHelper.accessor('lenderRebate', {
      header: () => <ExGSTHeader label="Lender Rebate" />,
      size: 130,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.totalLenderRebate.currency}</Typography>
        ) : (
          row.original.lenderRebate.currency
        ),
      meta: { align: 'right' },
    }),
    columnHelper.accessor('brokerage', {
      header: () => <ExGSTHeader label="Brokerage" />,
      size: 110,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.totalBrokerage.currency}</Typography>
        ) : (
          row.original.brokerage.currency
        ),
      meta: { align: 'right' },
    }),
    columnHelper.accessor('totalCommission', {
      header: () => <ExGSTHeader label="Total Commission" />,
      size: 160,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.totalCommission.currency}</Typography>
        ) : (
          row.original.totalCommission.currency
        ),
      meta: { align: 'right' },
    }),
    columnHelper.accessor('naf', {
      header: 'NAF',
      size: 110,
      cell: ({ row }) =>
        isBrokerRow(row.original) ? (
          <Typography variant={'body2'}>{row.original.totalNaf.currency}</Typography>
        ) : (
          row.original.naf.currency
        ),
      meta: { align: 'right' },
    }),
    columnHelper.accessor('introducer', {
      header: 'Introducer',
      minSize: 150,
      cell: ({ row }) => (isBrokerRow(row.original) ? null : row.original.introducer),
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('introducerContact', {
      header: 'Introducer Contact',
      minSize: 150,
      cell: ({ row }) => (isBrokerRow(row.original) ? null : row.original.introducerContact),
      meta: { textOverflow: true },
    }),
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
  ] as ColumnDef<TableRow, any>[];

  return (
    <Stack spacing={2} flex={1} minHeight={0} overflow="hidden">
      <Stack direction="row" spacing={4} mx={2} flexWrap="wrap">
        <KeyValue keyText="Total Records" valueText={data.totalRecords} />
        <KeyValue keyText="Total Origination Fee (exGST)" valueText={data.totalOriginationFee.currency} />
        <KeyValue keyText="Total Lender Rebate (exGST)" valueText={data.totalLenderRebate.currency} />
        <KeyValue keyText="Total Brokerage (exGST)" valueText={data.totalBrokerage.currency} />
        <KeyValue keyText="Total Commission (exGST)" valueText={data.totalCommission.currency} />
        <KeyValue keyText="Total NAF" valueText={data.totalNaf.currency} />
      </Stack>

      <NodifiTable
        data={
          shouldGroupByBroker
            ? (data.brokers as TableRow[])
            : (data.brokers.flatMap((broker) => broker.deals) as TableRow[])
        }
        columns={columns}
        subRowConfig={
          shouldGroupByBroker
            ? {
                getSubRows: (row) => (isBrokerRow(row) ? (row.deals as TableRow[]) : undefined),
                initiallyExpanded: true,
              }
            : undefined
        }
      />
    </Stack>
  );
};
