import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';

import { DateFormat } from '../../constants';
import { KeyValue } from '../common/KeyValue.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

const ExGSTHeader = ({ label }: { label: string }) => (
  <Stack>
    <span>{label}</span>
    <Typography variant="caption" color="text.secondary" fontWeight={400}>
      ex GST
    </Typography>
  </Stack>
);

export const PipelineSettlements = ({
  data,
}: {
  data: App.Crm.Dashboard.Data.Responses.PipelineSettlementsExpandedData;
}) => {
  const columnHelper = createColumnHelper<App.Crm.Dashboard.Data.Responses.PipelineSettlementsExpandedRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns: ColumnDef<App.Crm.Dashboard.Data.Responses.PipelineSettlementsExpandedRowData, any>[] = [
    columnHelper.accessor('enquiryNumber', {
      header: 'Enquiry Number',
      size: 140,
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('applicantName', {
      header: 'Applicant Name',
      minSize: 200,
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('settlementDate', {
      header: 'Settlement Date',
      size: 140,
      cell: (context) => {
        const value = context.getValue();
        return value ? format(new Date(value), DateFormat.DAY_MONTH_YEAR) : '-';
      },
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('dealName', {
      header: 'Deal Name',
      minSize: 200,
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('lender', {
      header: 'Lender',
      size: 120,
      cell: ({ row }) => {
        return row.original.lender ? (
          <LenderLogo slug={row.original.lender.slug} name={row.original.lender.name} maxWidth={100} maxHeight={20} />
        ) : null;
      },
    }),
    columnHelper.accessor('lenderReference', {
      header: 'Lender Reference',
      size: 130,
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('originationFee', {
      header: () => <ExGSTHeader label="Origination Fee" />,
      size: 140,
      cell: ({ row }) => row.original.originationFee.currency,
      meta: { align: 'right', textOverflow: true },
    }),
    columnHelper.accessor('lenderRebate', {
      header: () => <ExGSTHeader label="Lender Rebate" />,
      size: 130,
      cell: ({ row }) => row.original.lenderRebate.currency,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('brokerage', {
      header: () => <ExGSTHeader label="Brokerage" />,
      size: 110,
      cell: ({ row }) => row.original.brokerage.currency,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('totalCommission', {
      header: () => <ExGSTHeader label="Total Commission" />,
      size: 160,
      cell: ({ row }) => row.original.totalCommission.currency,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('naf', {
      header: 'NAF',
      size: 110,
      cell: ({ row }) => row.original.naf.currency,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('introducer', {
      header: 'Introducer',
      minSize: 150,
      cell: ({ row }) => row.original.introducer,
      meta: { textOverflow: true },
    }),
    columnHelper.accessor('introducerContact', {
      header: 'Introducer Contact',
      minSize: 150,
      cell: ({ row }) => row.original.introducerContact,
      meta: { textOverflow: true },
    }),
  ];

  return (
    <Stack spacing={2}>
      <Stack direction="row" spacing={4} flexWrap="wrap">
        <KeyValue keyText="Total Records" valueText={data.totalRecords} />
        <KeyValue keyText="Total Origination Fee (exGST)" valueText={data.totalOriginationFee.currency} />
        <KeyValue keyText="Total Lender Rebate (exGST)" valueText={data.totalLenderRebate.currency} />
        <KeyValue keyText="Total Brokerage (exGST)" valueText={data.totalBrokerage.currency} />
        <KeyValue keyText="Total Commission (exGST)" valueText={data.totalCommission.currency} />
        <KeyValue keyText="Total NAF" valueText={data.totalNaf.currency} />
      </Stack>

      <NodifiTable data={data.data} columns={columns} />
    </Stack>
  );
};
