import {
  Chip,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import { format } from 'date-fns';
import { useNavigate } from 'react-router-dom';

type DashboardTableProps = {
  page: number;
  perPage: number;
  total: number;
  onChangePage: (value: number) => void;
  onChangePerPage: (value: number) => void;
  referrals: App.PartnerPortal.Referrals.Data.Responses.ReferralData[];
  disablePartnerColumn?: boolean;
  disableTypeColumn?: boolean;
};

export const DashboardTable = ({
  page = 0,
  perPage = 10,
  total = 0,
  onChangePage,
  onChangePerPage,
  referrals,
  disablePartnerColumn,
  disableTypeColumn,
}: DashboardTableProps) => {
  const navigate = useNavigate();

  return (
    <TableContainer sx={{ flexGrow: 1, minHeight: 0, width: '100%' }}>
      <Table data-testid={'dashboard-table'} stickyHeader aria-label="sticky table">
        <TableHead>
          <TableRow>
            <TableCell>Name</TableCell>
            <TableCell width={250}>Business Use</TableCell>
            <TableCell width={150} align={'right'}>
              Amount
            </TableCell>
            <TableCell width={150} align={'right'}>
              Date Created
            </TableCell>
            <TableCell width={150}>Submitted By</TableCell>
            {!disablePartnerColumn && <TableCell>Partner</TableCell>}
            {!disableTypeColumn && <TableCell>Type</TableCell>}
            <TableCell width={200}>Stage</TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {referrals.length > 0 ? (
            referrals.map((referral) => {
              return (
                <TableRow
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
                  {!disablePartnerColumn && (
                    <TableCell sx={{ textWrap: 'nowrap' }}>
                      <Typography>{referral.submittedTo.name}</Typography>
                    </TableCell>
                  )}
                  {!disableTypeColumn && (
                    <TableCell sx={{ textWrap: 'nowrap' }}>
                      <Typography>{t(referral.referralType, { ns: 'referralTypeValue' })}</Typography>
                    </TableCell>
                  )}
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
                </TableRow>
              );
            })
          ) : (
            <TableRow>
              <TableCell colSpan={8}>
                <Typography>No Results Found</Typography>
              </TableCell>
            </TableRow>
          )}
        </TableBody>
      </Table>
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
