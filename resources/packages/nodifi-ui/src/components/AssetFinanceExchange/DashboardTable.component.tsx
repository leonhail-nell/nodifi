import {
  Box,
  Chip,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  Typography,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import { format } from 'date-fns';
import { useNavigate } from 'react-router-dom';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

export const DashboardTable = ({
  page = 0,
  perPage = 10,
  total = 0,
  onChangePage,
  onChangePerPage,
  referrals,
}: {
  page: number;
  perPage: number;
  total: number;
  onChangePage: (value: number) => void;
  onChangePerPage: (value: number) => void;
  referrals: App.PartnerPortal.Referrals.Data.Responses.ReferralData[];
}) => {
  const navigate = useNavigate();

  return (
    <TableContainer>
      {referrals && referrals.length > 0 ? (
        <Table data-testid={'dashboard-table'} stickyHeader aria-label="sticky table">
          <TableHead>
            <StyledTableRow>
              <TableCell>Name</TableCell>
              <TableCell width={150}>Business Use</TableCell>
              <TableCell width={150} align={'right'}>
                Amount
              </TableCell>
              <TableCell width={150} align={'right'}>
                Date Created
              </TableCell>
              <TableCell width={150}>Submitted By</TableCell>
              <TableCell>Partner</TableCell>
              <TableCell>Type</TableCell>
              <TableCell width={200}>Stage</TableCell>
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {referrals.map((referral) => {
              return (
                <StyledTableRow
                  hover
                  tabIndex={-1}
                  key={referral.id}
                  onClick={() => navigate(`./referrals/${referral.applicationGuid}`)}
                >
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{referral.client.fullName}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{referral.isForBusiness ? 'Yes' : 'No'}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }} align={'right'}>
                    <Typography>{referral.proposedLoanAmount?.currency ?? '-'}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }} align={'right'}>
                    <Typography>{format(new Date(referral.createdAt), 'dd/MM/yyyy')}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{referral.submittedBy.name}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{referral.submittedTo.name}</Typography>
                  </TableCell>
                  <TableCell sx={{ textWrap: 'nowrap' }}>
                    <Typography>{t(referral.referralType, { ns: 'referralTypeValue' })}</Typography>
                  </TableCell>
                  <TableCell>
                    <Chip
                      size="small"
                      sx={(theme) => ({
                        backgroundColor: theme.palette.info.lighter,
                        color: theme.palette.info.main,
                      })}
                      label={referral.status}
                    />
                  </TableCell>
                </StyledTableRow>
              );
            })}
          </TableBody>
        </Table>
      ) : (
        <Box sx={{ width: '100%', textAlign: 'center', p: '20px' }}>No Results Found</Box>
      )}
      <TablePagination
        component="div"
        count={total}
        rowsPerPage={perPage}
        page={page}
        onPageChange={(_, newPage) => onChangePage(newPage)}
        onRowsPerPageChange={(e) => onChangePerPage(parseInt(e.target.value))}
      />
    </TableContainer>
  );
};
