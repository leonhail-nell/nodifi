import {
  Motion,
  PageContainer,
  PageContent,
  PageLoader,
  SecurityTableRowCollapse,
  TableRowCollapse,
} from '@/components';
import { useGetSecurities } from '@/hooks';
import { Add, KeyboardArrowDown } from '@mui/icons-material';
import {
  Button,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
  styled,
} from '@mui/material';
import { MouseEvent, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const StyledButton = styled(Button)(({ theme }) => ({
  justifyContent: 'center',
  alignItems: 'center',
  color: theme.palette.text.primary,
  backgroundColor: theme.palette.primary.lighter,
  width: '480px',
  ':hover': {
    backgroundColor: theme.palette.primary.light,
  },
  '& .MuiButton-startIcon': { flexShrink: 0, marginX: 0 },
}));

const SecuritiesRow = (props: { row: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const navigate = useNavigate();
  const { row } = props;
  const [open, setOpen] = useState(false);

  const handleClickOpen = (e: MouseEvent) => {
    e.stopPropagation();
    setOpen(!open);
  };

  return (
    <>
      <TableRow id={`security-${row.id}`} onClick={() => navigate(`${row.id}`)}>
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

  const navigate = useNavigate();

  return (
    <PageContainer sx={{ my: 2 }}>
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
                securities?.length > 0 &&
                securities?.map((security) => <SecuritiesRow key={security.id} row={security} />)}
            </TableBody>
          </Table>
        </TableContainer>

        <Stack
          sx={(theme) => ({
            justifyContent: 'center',
            alignItems: 'center',
            p: 1,
            mt: 2,
            border: '1px dashed',
            borderColor: theme.palette.grey[200],
          })}
        >
          <StyledButton
            onClick={() => navigate(`create`)}
            variant="light"
            startIcon={<Add sx={{ paddingRight: 0.5 }} />}
          >
            Security
          </StyledButton>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
