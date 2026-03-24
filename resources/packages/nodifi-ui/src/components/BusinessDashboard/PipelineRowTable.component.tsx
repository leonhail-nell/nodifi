import Button from '@mui/material/Button';
import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { fromIsoDate } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

interface PipelineRowTableProps {
  title: string;
  subtitle: string;
  rows: App.Crm.Dashboard.Data.Responses.PipelineRowData[];
  onViewMore: () => void;
  isLoading?: boolean;
  isEstimatedSettlement?: boolean;
}

const ExGSTHeader = ({ label }: { label: string }) => (
  <Stack>
    <Typography variant={'body2'}>{label}</Typography>
    <Typography variant="caption" color="text.secondary" fontWeight={400} align={'right'}>
      Ex GST
    </Typography>
  </Stack>
);

export const PipelineRowTable = ({
  title,
  subtitle,
  rows,
  onViewMore,
  isLoading,
  isEstimatedSettlement = false,
}: PipelineRowTableProps) => {
  const columnHelper = createColumnHelper<App.Crm.Dashboard.Data.Responses.PipelineRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns: ColumnDef<App.Crm.Dashboard.Data.Responses.PipelineRowData, any>[] = [
    columnHelper.accessor('enquiryReference', {
      header: 'Enquiry #',
      minSize: 60,
    }),
    columnHelper.accessor('dealName', {
      header: 'Deal Name',
      minSize: 120,
    }),
    columnHelper.accessor('totalCommission.currency', {
      header: () => <ExGSTHeader label={'Total Commission'} />,
      minSize: 90,
      meta: { align: 'right' },
    }),
    columnHelper.accessor('settlementDate', {
      header: isEstimatedSettlement ? 'Estimated Settlement Date' : 'Settlement Date',
      minSize: 130,
      cell: ({ getValue }) => {
        const date = fromIsoDate(getValue());
        return date ? format(date, DateFormat.DAY_MONTH_YEAR) : null;
      },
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
