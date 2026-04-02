import Button from '@mui/material/Button';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

interface IntroducerPipelineTableProps {
  title: string;
  subtitle: string;
  rows: App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData[];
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

export const IntroducerPipelineTable = ({
  title,
  subtitle,
  rows,
  onViewMore,
  isLoading,
}: IntroducerPipelineTableProps) => {
  const columnHelper = createColumnHelper<App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns: ColumnDef<App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData, any>[] = [
    columnHelper.accessor('introducerName', {
      header: 'Introducer',
      minSize: 150,
      cell: ({ getValue }) => <Typography variant={'body2'}>{getValue()}</Typography>,
    }),
    columnHelper.accessor('totalCommission.currency', {
      header: () => <ExGSTHeader label="Total Commission" />,
      minSize: 120,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('partnerSplits.currency', {
      header: () => <ExGSTHeader label="Partner Splits" />,
      minSize: 120,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('netCommission.currency', {
      header: () => <ExGSTHeader label="Net Commission" />,
      minSize: 120,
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
