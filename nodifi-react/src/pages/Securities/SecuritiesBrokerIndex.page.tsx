import {
  Motion,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SecurityTableRowCollapse,
  TableRowCollapse,
} from '@/components';
import { useSecurities } from '@/hooks';
import { Add, KeyboardArrowDown } from '@mui/icons-material';
import {
  IconButton,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { MouseEvent, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const SecuritiesRow = (props: { row: App.Data.Applications.PurchaseData }) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { row } = props;
  const [open, setOpen] = useState(false);

  const handleClickOpen = (e: MouseEvent) => {
    e.stopPropagation();
    setOpen(!open);
  };

  return (
    <>
      <TableRow id={`security-${row.id}`} onClick={() => navigate(`/securities/${application}/${row.id}`)}>
        <TableCell scope="row">
          <Typography variant="body1">
            {`${row.condition} ${row.buildDate} ${row.make} ${row.model} ${row.variant}`}
          </Typography>
        </TableCell>
        <TableCell align="right">{row.purchasePrice?.currency}</TableCell>
        <TableCell align="right">{row.requiredLoanAmount?.currency}</TableCell>
        <TableCell align="right" size={'small'} width={10} onClick={(e: MouseEvent) => handleClickOpen(e)}>
          <IconButton aria-label="expand row" size="small" disableTouchRipple>
            <Motion key={row.id} type="rotate" animate={open}>
              <KeyboardArrowDown fontSize="small" />
            </Motion>
          </IconButton>
        </TableCell>
      </TableRow>
      <TableRowCollapse
        open={open}
        tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
        tableCellProps={{ colSpan: 4 }}
      >
        <SecurityTableRowCollapse security={row} />
      </TableRowCollapse>
    </>
  );
};

export const SecuritiesBrokerIndex = () => {
  const { application } = useParams();
  const {
    data: securities,
    isLoading: isSecuritiesLoading,
    isSuccess: isSecuritiesSuccess,
    isError: isSecuritiesError,
  } = useSecurities(application || '');

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Security',
        icon: Add,
        onClick: () => navigate(`/securities/${application}/create`),
      },
    ];
  }, [navigate, application]);

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title="Securities" actions={pageActions} />
      </PageHeader>

      <PageContent>
        <TableContainer>
          <Table aria-label="collapsible table" id="securities-table">
            <TableHead>
              <TableRow>
                <TableCell>Description</TableCell>
                <TableCell align="right" width={180}>
                  Purchase Price
                </TableCell>
                <TableCell align="right" width={180}>
                  Loan Amount
                </TableCell>
                <TableCell />
              </TableRow>
            </TableHead>
            <TableBody>
              {isSecuritiesLoading && <PageLoader isLoading={true} />}

              {isSecuritiesError && (
                <TableRow>
                  <TableCell colSpan={4} align="center">
                    <Typography variant={'body1'}>Unable to fetch securities for this application</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isSecuritiesSuccess && !securities?.length && (
                <TableRow>
                  <TableCell colSpan={4} align="center">
                    <Typography variant={'body1'}>No securities found</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isSecuritiesSuccess &&
                securities?.length &&
                securities?.map((security) => <SecuritiesRow key={security.id} row={security} />)}
            </TableBody>
          </Table>
        </TableContainer>
      </PageContent>
    </PageContainer>
  );
};
