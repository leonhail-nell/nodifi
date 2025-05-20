import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { StyledTableRow } from '../../../Tables/StyledTableRow.component';

interface UseOfFundsTableProps {
  sourcesOfAdditionalFunds?: App.ApplicationForms.CommercialScenarios.Data.Responses.SourcesOfAdditionalFundsData[];
  totalAdditionalFunds?: App.Data.MoneyData;
  totalAmountFinanced?: App.Data.MoneyData;
}

export const UseOfFundsTable = ({
  sourcesOfAdditionalFunds = [],
  totalAdditionalFunds,
  totalAmountFinanced,
}: UseOfFundsTableProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h3">Source and use of Funds</Typography>

      <TableContainer>
        <Table id="use-of-funds">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell width={'17%'}>Business</TableCell>
              <TableCell width={'17%'}>Product Type</TableCell>
              <TableCell width={'11%'}>Lender</TableCell>
              <TableCell width={'11%'} align={'right'}>
                Additional Funds
              </TableCell>
              <TableCell width={'11%'} align={'right'}>
                Amount Financed
              </TableCell>
              <TableCell width={'33%'}>Use of Funds</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {sourcesOfAdditionalFunds.length > 0 ? (
              sourcesOfAdditionalFunds.map((item) => (
                <StyledTableRow key={item.id} noCursor noHover>
                  <TableCell data-testid="business-name">
                    <Typography>{item.name}</Typography>
                  </TableCell>
                  <TableCell data-testid="facility">{item.facility}</TableCell>
                  <TableCell data-testid="lender">{item.lender}</TableCell>
                  <TableCell data-testid="additional-funds" align="right">
                    {item.additionalFunds.currency}
                  </TableCell>
                  <TableCell data-testid="amount-financed" align="right">
                    {item.amountFinanced.currency}
                  </TableCell>
                  <TableCell data-testid="use-of-funds">{item.useOfFunds}</TableCell>
                </StyledTableRow>
              ))
            ) : (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell colSpan={6}>
                  <Typography sx={{ color: (theme) => theme.palette.text.secondary }}>No additional funds.</Typography>
                </TableCell>
              </StyledTableRow>
            )}

            {sourcesOfAdditionalFunds.length > 0 && (
              <StyledTableRow noCursor noHover noBorderBottom>
                <TableCell>
                  <Typography variant="body2">Total</Typography>
                </TableCell>
                <TableCell></TableCell>
                <TableCell></TableCell>
                <TableCell data-testid="total" align="right">
                  <Typography variant="body2">{totalAdditionalFunds?.currency}</Typography>
                </TableCell>
                <TableCell data-testid="total" align="right">
                  <Typography variant="body2">{totalAmountFinanced?.currency}</Typography>
                </TableCell>
                <TableCell></TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
