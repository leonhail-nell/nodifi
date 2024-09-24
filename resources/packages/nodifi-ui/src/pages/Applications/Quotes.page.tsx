import { ApplicationQuoteMenu, StyledTableRow } from '@/components';
import { Add, WarningAmber } from '@mui/icons-material';
import {
  Box,
  Button,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  Tooltip,
  Typography,
} from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const Quotes = () => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2} marginY={2}>
      <Box display="flex" justifyContent="end" bgcolor={(theme) => theme.palette.grey[50]} padding={2}>
        <Button variant="contained" color="primary" startIcon={<Add />} onClick={() => navigate('./new')}>
          Quote
        </Button>
      </Box>
      <TableContainer>
        <Table>
          <TableHead>
            <StyledTableRow noCursor noHover>
              <TableCell>Name</TableCell>
              <TableCell>Product Type</TableCell>
              <TableCell>Lender</TableCell>
              <TableCell>Loan Amount</TableCell>
              <TableCell>Balloon</TableCell>
              <TableCell>Term</TableCell>
              <TableCell>Date Created</TableCell>
              <TableCell></TableCell>
              <TableCell></TableCell>
            </StyledTableRow>
          </TableHead>

          <TableBody>
            <StyledTableRow noCursor noHover>
              <TableCell>Loan Calculator</TableCell>
              <TableCell>Chattel Mortgage / SSA</TableCell>
              <TableCell>Pepper</TableCell>
              <TableCell>$999,999,999.00</TableCell>
              <TableCell>$999,999,999.00</TableCell>
              <TableCell>60 Months</TableCell>
              <TableCell>
                <Typography color="text.secondary" variant="small">
                  01/01/2024
                </Typography>
              </TableCell>
              <TableCell>
                <Tooltip title="Invalid Due To Updated Fact Find" placement="top">
                  <WarningAmber color="warning" />
                </Tooltip>
              </TableCell>
              <TableCell>
                <ApplicationQuoteMenu />
              </TableCell>
            </StyledTableRow>
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
