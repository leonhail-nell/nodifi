import CallMergeIcon from '@mui/icons-material/CallMerge';
import { Button, Stack, Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { formatCurrency } from '@nodifi/utils';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

type UnmappedLiabilitiesTableProps = {
  liabilities: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
  onClick?: (liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData) => void;
};

export const UnmappedLiabilitiesTable = ({ liabilities, onClick }: UnmappedLiabilitiesTableProps) => {
  return (
    <Stack border={1} borderColor={'grey.300'} spacing={1} padding={2}>
      <Stack spacing={1} direction={'row'} alignItems={'center'}>
        <CallMergeIcon color={'warning'} />
        <Typography variant={'body2'} color={'warning'}>
          Merge With Unmapped Liability
        </Typography>
      </Stack>

      <TableContainer>
        <Table data-testid={'unmapped-liabilities-table'} sx={{ '& tr:last-child td': { borderBottom: 'none' } }}>
          <TableHead>
            <StyledTableRow noCursor>
              <TableCell>
                <Typography variant={'body2'}>Liability Type</Typography>
              </TableCell>
              <TableCell>
                <Typography variant={'body2'}>Borrowed</Typography>
              </TableCell>
              <TableCell>
                <Typography variant={'body2'}>Owing</Typography>
              </TableCell>
              <TableCell>
                <Stack direction={'row'} alignItems={'center'}>
                  <Typography variant={'body2'}>Expenses</Typography>
                  <Typography variant={'body2'} color={'text.secondary'}>
                    &nbsp; /month
                  </Typography>
                </Stack>
              </TableCell>
              <TableCell />
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {liabilities.map((liability) => (
              <StyledTableRow key={liability.id} noHover>
                <TableCell>{t(`kinds:${liability.kind}`)}</TableCell>
                <TableCell>{liability.amountFinanced?.currency ?? formatCurrency(0)}</TableCell>
                <TableCell>{liability.amountOwing?.currency ?? formatCurrency(0)}</TableCell>
                <TableCell>{liability.paymentAmount?.currency ?? formatCurrency(0)}</TableCell>
                <TableCell align={'right'}>
                  <Button
                    variant={'light'}
                    color={'warning'}
                    size={'small'}
                    onClick={() => onClick?.(liability)}
                    startIcon={<CallMergeIcon />}
                  >
                    Merge
                  </Button>
                </TableCell>
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
