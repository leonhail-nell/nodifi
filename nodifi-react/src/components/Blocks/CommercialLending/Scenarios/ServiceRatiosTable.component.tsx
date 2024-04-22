import { StyledTableRow } from '@/components';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

interface ServiceRatiosTableProps {
  label: string;
  serviceRatio?: App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.ServicingRatios;
}

export const ServiceRatiosTable = ({ serviceRatio, label }: ServiceRatiosTableProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">{label} Servicing Ratios</Typography>

      <TableContainer>
        <Table aria-label="collapsible table" id="securities-table">
          <TableHead>
            <TableRow sx={{ cursor: 'auto' }}>
              <TableCell>&nbsp;</TableCell>
              {serviceRatio?.years.map((year) => (
                <TableCell align="right">
                  <Typography>{year}</Typography>
                </TableCell>
              ))}
            </TableRow>
          </TableHead>
          <TableBody>
            {serviceRatio?.data.map((data) => (
              <StyledTableRow>
                <TableCell>
                  <Typography>{data.label}</Typography>
                </TableCell>
                {data.values.map((value) => (
                  <TableCell align="right">
                    <Typography>{value.data}</Typography>
                  </TableCell>
                ))}
              </StyledTableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
