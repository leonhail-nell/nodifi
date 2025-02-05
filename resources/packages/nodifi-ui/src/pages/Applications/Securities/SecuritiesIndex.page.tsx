import {
  Motion,
  PageContainer,
  PageContent,
  PageLoader,
  SecurityTableRowCollapse,
  TableRowCollapse,
} from '@/components';
import { useApplication, useGetSecurities } from '@/hooks';
import Add from '@mui/icons-material/Add';
import KeyboardArrowDown from '@mui/icons-material/KeyboardArrowDown';
import {
  Box,
  Button,
  IconButton,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { MouseEvent, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const SecuritiesRow = (props: {
  row: App.Enablement.Data.Responses.SecurityIndexData;
  navigationDisabled: boolean;
}) => {
  const navigate = useNavigate();
  const { row, navigationDisabled } = props;
  const [open, setOpen] = useState(false);

  const handleClickOpen = (e: MouseEvent) => {
    e.stopPropagation();
    setOpen(!open);
  };

  const handleTableRowClick = () => {
    if (navigationDisabled) {
      return;
    }

    navigate(`${row.id}`);
  };

  return (
    <>
      <TableRow id={`security-${row.id}`} onClick={handleTableRowClick}>
        <TableCell scope="row">
          <Typography variant="body1">{row.displayName}</Typography>
        </TableCell>
        <TableCell align="right">{row.purchasePrice?.currency}</TableCell>
        <TableCell align="right">{row.loanAmount?.currency}</TableCell>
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

export const SecuritiesIndex = () => {
  const { application } = useParams();
  const {
    data: securities,
    isLoading: isSecuritiesLoading,
    isSuccess: isSecuritiesSuccess,
    isError: isSecuritiesError,
  } = useGetSecurities(application);
  const { data: applicationData } = useApplication(application);

  const navigate = useNavigate();

  return (
    <PageContainer sx={{ my: 2 }}>
      <PageContent>
        <Box display="flex" justifyContent="end" bgcolor={(theme) => theme.palette.grey[50]} padding={2} mb={2}>
          <Button
            variant="contained"
            color="primary"
            startIcon={<Add />}
            onClick={() => navigate('create')}
            disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
          >
            Security
          </Button>
        </Box>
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
                securities?.length > 0 &&
                securities?.map((security) => (
                  <SecuritiesRow
                    key={security.id}
                    row={security}
                    navigationDisabled={!!applicationData?.applicationUserContext?.isEditApplicationDisabled}
                  />
                ))}
            </TableBody>
          </Table>
        </TableContainer>
      </PageContent>
    </PageContainer>
  );
};
