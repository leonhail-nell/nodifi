import Button from '@mui/material/Button';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

interface PipelineTableProps {
  title: string;
  subtitle: string;
  rows: App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData[];
  onViewMore: () => void;
  isLoading?: boolean;
}

const ExGSTHeader = ({ label }: { label: string }) => (
  <Stack>
    <Typography variant={'body2'}>{label}</Typography>
    <Typography variant="caption" color="text.secondary" fontWeight={400} align={'right'}>
      Ex GST
    </Typography>
  </Stack>
);

export const PipelineTable = ({ title, subtitle, rows, onViewMore, isLoading }: PipelineTableProps) => {
  const columnHelper = createColumnHelper<App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns: ColumnDef<App.Crm.Dashboard.Data.Responses.PipelineAggregatedRowData, any>[] = [
    columnHelper.accessor('brokerName', {
      header: 'Broker',
      minSize: 130,
      cell: ({ getValue }) => <Typography variant={'body2'}>{getValue()}</Typography>,
    }),
    columnHelper.accessor('originationFee.currency', {
      header: () => <ExGSTHeader label="Origination Fee" />,
      minSize: 140,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('lenderRebate.currency', {
      header: () => <ExGSTHeader label="Lender Rebate" />,
      minSize: 130,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('brokerage.currency', {
      header: () => <ExGSTHeader label="Brokerage" />,
      minSize: 90,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('totalCommission.currency', {
      header: () => <ExGSTHeader label="Total Commission" />,
      minSize: 140,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('records', {
      header: 'Records',
      minSize: 100,
      meta: { align: 'right' },
    }),
  ];

  return (
    <Stack spacing={2}>
      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Stack>
          <Typography color={'textSecondary'} variant={'h6'}>
            {title}
          </Typography>
          <Typography color={'textSecondary'} variant={'small'}>
            {subtitle}
          </Typography>
        </Stack>
        <Button onClick={onViewMore} size={'medium'} color={'info'} variant={'light'}>
          View More
        </Button>
      </Stack>

      <NodifiTable data={rows} columns={columns} isLoading={isLoading} />
    </Stack>
  );
};
