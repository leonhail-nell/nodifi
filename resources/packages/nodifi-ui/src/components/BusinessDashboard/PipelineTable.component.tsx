import Button from '@mui/material/Button';
import Card from '@mui/material/Card';
import CardContent from '@mui/material/CardContent';
import Stack from '@mui/material/Stack';
import Table from '@mui/material/Table';
import TableBody from '@mui/material/TableBody';
import TableCell from '@mui/material/TableCell';
import TableContainer from '@mui/material/TableContainer';
import TableHead from '@mui/material/TableHead';
import TableRow from '@mui/material/TableRow';
import Typography from '@mui/material/Typography';
import type { PipelineBrokerRow } from './businessDashboard.types';

const currencyFormatter = new Intl.NumberFormat('en-AU', {
  style: 'currency',
  currency: 'AUD',
  maximumFractionDigits: 0,
});

interface PipelineTableProps {
  title: string;
  rows: PipelineBrokerRow[];
  onViewMore?: () => void;
}

export const PipelineTable = ({ title, rows, onViewMore }: PipelineTableProps) => {
  const totalRecords = rows.reduce((sum, row) => sum + row.records, 0);
  const totalCommission = rows.reduce((sum, row) => sum + row.totalCommission, 0);

  return (
    <Card>
      <CardContent>
        <Stack spacing={2}>
          <Stack direction="row" justifyContent="space-between" alignItems="center">
            <Stack>
              <Typography variant="subtitle1" fontWeight="bold">
                {title}
              </Typography>
              <Typography variant="body2" color="text.secondary">
                {totalRecords} records &middot; {currencyFormatter.format(totalCommission)} total commission
              </Typography>
            </Stack>
            <Button size="small" onClick={onViewMore}>
              View More
            </Button>
          </Stack>

          <TableContainer>
            <Table size="small">
              <TableHead>
                <TableRow>
                  <TableCell>Broker</TableCell>
                  <TableCell align="right">Origination Fee Ex GST</TableCell>
                  <TableCell align="right">Lender Rebate Ex GST</TableCell>
                  <TableCell align="right">Brokerage Ex GST</TableCell>
                  <TableCell align="right">Total Commission Ex GST</TableCell>
                  <TableCell align="right">Records</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {rows.map((row) => (
                  <TableRow key={row.broker}>
                    <TableCell>{row.broker}</TableCell>
                    <TableCell align="right">{currencyFormatter.format(row.originationFee)}</TableCell>
                    <TableCell align="right">{currencyFormatter.format(row.lenderRebate)}</TableCell>
                    <TableCell align="right">{currencyFormatter.format(row.brokerage)}</TableCell>
                    <TableCell align="right" sx={{ fontWeight: 'bold' }}>
                      {currencyFormatter.format(row.totalCommission)}
                    </TableCell>
                    <TableCell align="right">{row.records}</TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </TableContainer>
        </Stack>
      </CardContent>
    </Card>
  );
};
